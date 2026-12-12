<?php

namespace App\Services;

use App\Models\NotificationCampaign;
use App\Models\User;
use App\Notifications\EducationBroadcastNotification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class NotificationCampaignService
{
    public function sendDueCampaigns(): int
    {
        $campaignIds = NotificationCampaign::query()
            ->where('status', 'scheduled')
            ->where('scheduled_at', '<=', now())
            ->orderBy('scheduled_at')
            ->pluck('id');
        $sentCampaigns = 0;

        foreach ($campaignIds as $campaignId) {
            $wasSent = DB::transaction(function () use ($campaignId): bool {
                $campaign = NotificationCampaign::query()
                    ->lockForUpdate()
                    ->find($campaignId);

                if ($campaign === null || $campaign->status !== 'scheduled' || $campaign->scheduled_at === null || $campaign->scheduled_at->isFuture()) {
                    return false;
                }

                $recipientCount = 0;

                User::query()
                    ->where('role', 'user')
                    ->where('education_notifications_enabled', true)
                    ->orderBy('id')
                    ->chunkById(100, function (Collection $recipients) use ($campaign, &$recipientCount): void {
                        foreach ($recipients as $recipient) {
                            $recipient->notify(new EducationBroadcastNotification(
                                $campaign->id,
                                $campaign->title,
                                $campaign->message,
                            ));
                            $recipientCount++;
                        }
                    });

                $campaign->update([
                    'status' => 'sent',
                    'recipients_count' => $recipientCount,
                    'sent_at' => now(),
                ]);

                return true;
            });

            if ($wasSent) {
                $sentCampaigns++;
            }
        }

        return $sentCampaigns;
    }
}
