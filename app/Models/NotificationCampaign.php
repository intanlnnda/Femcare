<?php

namespace App\Models;

use Database\Factories\NotificationCampaignFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationCampaign extends Model
{
    /** @use HasFactory<NotificationCampaignFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'message',
        'audience',
        'channel',
        'scheduled_at',
        'status',
        'recipients_count',
        'sent_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sent_at' => 'datetime',
            'recipients_count' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
