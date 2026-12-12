<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KbMethod extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'is_hormonal' => 'boolean',
            'breastfeeding_safe' => 'boolean',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
            'pros' => 'array',
            'cons' => 'array',
            'side_effects' => 'array',
            'suitability' => 'array',
            'myth_fact' => 'array',
        ];
    }

    public function schedules()
    {
        return $this->hasMany(KbSchedule::class);
    }

    public function histories()
    {
        return $this->hasMany(KbHistory::class);
    }
}
