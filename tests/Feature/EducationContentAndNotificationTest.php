<?php

namespace Tests\Feature;

use App\Models\EducationArticle;
use App\Models\NotificationCampaign;
use App\Models\User;
use App\Notifications\EducationBroadcastNotification;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class EducationContentAndNotificationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_admin_can_create_an_article_and_advance_it_through_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.content'))
            ->assertOk()
            ->assertSee('Buat artikel baru');

        $this->post(route('admin.content.store'), [
            'title' => 'Mengenal pilihan metode KB',
            'category' => 'Dasar KB',
            'author_name' => 'Tim Edukasi FemCare',
            'summary' => 'Panduan awal untuk mengenal pilihan metode KB.',
            'content' => 'Diskusikan kebutuhan dan kondisi kesehatan Anda bersama tenaga kesehatan.',
            'source_reference' => 'Kementerian Kesehatan Republik Indonesia',
        ])
            ->assertRedirect();

        $article = EducationArticle::query()
            ->where('title', 'Mengenal pilihan metode KB')
            ->firstOrFail();
        $this->assertSame('draft', $article->status);

        $this->patch(route('admin.content.advance', $article))->assertRedirect();
        $this->assertDatabaseHas('education_articles', [
            'id' => $article->id,
            'status' => 'editorial_review',
        ]);

        $this->patch(route('admin.content.advance', $article))->assertRedirect();
        $this->assertDatabaseHas('education_articles', [
            'id' => $article->id,
            'status' => 'medical_review',
        ]);

        $this->patch(route('admin.content.advance', $article))->assertRedirect();
        $this->assertDatabaseHas('education_articles', [
            'id' => $article->id,
            'status' => 'published',
        ]);
        $this->assertNotNull($article->fresh()->published_at);
    }

    public function test_admin_can_save_a_notification_template_and_view_campaign_list(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('admin.notifications'))
            ->assertOk()
            ->assertSee('Kelola Notifikasi');

        $this->post(route('admin.notifications.store'), [
            'title' => 'Template pengingat edukasi KB',
            'message' => 'Baca informasi KB terbaru bersama FemCare.',
            'action' => 'draft',
        ])->assertRedirect();

        $campaign = NotificationCampaign::query()
            ->where('title', 'Template pengingat edukasi KB')
            ->firstOrFail();
        $this->assertSame('draft', $campaign->status);
    }

    public function test_due_campaign_sends_in_app_notifications_only_to_subscribed_users(): void
    {
        $this->travelTo(now()->startOfMinute());
        $admin = User::factory()->create(['role' => 'admin']);
        $subscriber = User::factory()->subscribedToEducationNotifications()->create(['role' => 'user']);
        $unsubscribedUser = User::factory()->create([
            'role' => 'user',
            'education_notifications_enabled' => false,
        ]);
        Notification::fake();

        $this->actingAs($admin)
            ->post(route('admin.notifications.store'), [
                'title' => 'Pengingat edukasi KB',
                'message' => 'Baca informasi KB terbaru bersama FemCare.',
                'scheduled_at' => now()->addMinute()->format('Y-m-d H:i'),
                'action' => 'schedule',
            ])
            ->assertRedirect();

        $campaign = NotificationCampaign::query()
            ->where('title', 'Pengingat edukasi KB')
            ->firstOrFail();
        $this->assertSame('scheduled', $campaign->status);

        $this->travelTo(now()->addMinutes(2));
        $this->artisan('femcare:send-scheduled-notification-campaigns')->assertExitCode(0);

        $this->assertDatabaseHas('notification_campaigns', [
            'id' => $campaign->id,
            'status' => 'sent',
            'recipients_count' => 1,
        ]);
        Notification::assertSentTo($subscriber, EducationBroadcastNotification::class);
        Notification::assertNotSentTo($unsubscribedUser, EducationBroadcastNotification::class);
    }

    public function test_admin_content_and_campaign_routes_require_the_admin_role(): void
    {
        $this->get(route('admin.content'))->assertRedirect(route('login'));
        $this->get(route('admin.notifications'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)->get(route('admin.content'))->assertForbidden();
        $this->get(route('admin.notifications'))->assertForbidden();
    }

    public function test_schedule_action_requires_a_delivery_time(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $existingCampaignCount = NotificationCampaign::count();

        $this->actingAs($admin)
            ->post(route('admin.notifications.store'), [
                'title' => 'Informasi KB',
                'message' => 'Informasi untuk pengguna.',
                'action' => 'schedule',
            ])
            ->assertSessionHasErrors('scheduled_at');

        $this->assertDatabaseCount('notification_campaigns', $existingCampaignCount);
    }

    public function test_schedule_action_rejects_a_past_delivery_time(): void
    {
        $this->travelTo(now()->startOfMinute());
        $admin = User::factory()->create(['role' => 'admin']);
        $existingCampaignCount = NotificationCampaign::count();

        $this->actingAs($admin)
            ->post(route('admin.notifications.store'), [
                'title' => 'Informasi KB',
                'message' => 'Informasi untuk pengguna.',
                'action' => 'schedule',
                'scheduled_at' => now()->subMinute()->format('Y-m-d H:i'),
            ])
            ->assertSessionHasErrors('scheduled_at');

        $this->assertDatabaseCount('notification_campaigns', $existingCampaignCount);
    }

    public function test_users_cannot_read_another_users_notifications(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $otherUser = User::factory()->create(['role' => 'user']);
        $owner->notify(new EducationBroadcastNotification(1, 'Informasi privat', 'Pesan khusus pengguna.'));
        $notification = $owner->notifications()->firstOrFail();

        $this->actingAs($otherUser)
            ->get(route('notifications.index'))
            ->assertDontSee('Informasi privat');

        $this->patch(route('notifications.read', $notification->id))->assertNotFound();
        $this->assertDatabaseHas('notifications', [
            'id' => $notification->id,
            'notifiable_id' => $owner->id,
            'read_at' => null,
        ]);

        $this->actingAs($owner)
            ->patch(route('notifications.read', $notification->id))
            ->assertRedirect();

        $this->assertDatabaseMissing('notifications', [
            'id' => $notification->id,
            'read_at' => null,
        ]);

        $this->get(route('notifications.index'))
            ->assertSee('Informasi privat');
    }
}
