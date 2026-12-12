<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssessmentRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'option_id',
        'target_type',
        'target_value',
        'kb_method_id',
        'score_impact',
        'explanation',
    ];

    protected $casts = [
        'option_id' => 'integer',
        'kb_method_id' => 'integer',
        'score_impact' => 'integer',
    ];

    /**
     * @return BelongsTo<AssessmentOption, $this>
     */
    public function option(): BelongsTo
    {
        return $this->belongsTo(AssessmentOption::class, 'option_id');
    }

    /**
     * @return BelongsTo<KbMethod, $this>
     */
    public function method(): BelongsTo
    {
        return $this->belongsTo(KbMethod::class, 'kb_method_id');
    }
}
