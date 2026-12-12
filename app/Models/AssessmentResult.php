<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentResult extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'answers' => 'array',
            'top_recommendations' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
