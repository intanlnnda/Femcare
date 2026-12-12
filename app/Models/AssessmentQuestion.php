<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssessmentQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'step_order',
        'question',
        'description',
        'input_type',
        'is_required',
        'is_active',
    ];

    protected $casts = [
        'step_order' => 'integer',
        'is_required' => 'boolean',
        'is_active' => 'boolean',
    ];

    /**
     * @return HasMany<AssessmentOption, $this>
     */
    public function options(): HasMany
    {
        return $this->hasMany(AssessmentOption::class, 'question_id')->orderBy('sort_order')->orderBy('id');
    }

    /**
     * @return HasMany<AssessmentOption, $this>
     */
    public function activeOptions(): HasMany
    {
        return $this->hasMany(AssessmentOption::class, 'question_id')
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
