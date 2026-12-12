<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class EducationBroadcastNotification extends Notification
{
    public function __construct(
        public int $campaignId,
        public string $title,
        public string $message,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * @return array{campaign_id: int, title: string, message: string, url: string}
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'campaign_id' => $this->campaignId,
            'title' => $this->title,
            'message' => $this->message,
            'url' => route('notifications.index'),
        ];
    }
}
