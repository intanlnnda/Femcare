<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KbSchedule extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'schedule_date' => 'date',
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kbMethod()
    {
        return $this->belongsTo(KbMethod::class);
    }
}
