<?php

namespace App\Console\Commands;

use App\Services\NotificationCampaignService;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('femcare:send-scheduled-notification-campaigns')]
#[Description('Send scheduled FemCare in-app notification campaigns')]
class SendScheduledNotificationCampaigns extends Command
{
    public function handle(NotificationCampaignService $campaignService): int
    {
        $sentCampaigns = $campaignService->sendDueCampaigns();
        $this->info("Sent {$sentCampaigns} notification campaign(s).");

        return self::SUCCESS;
    }
}
