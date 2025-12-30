<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentAnswer extends Model
{
    protected $fillable = [
        'assessment_result_id',
        'question_id',
        'selected_option',
        'is_correct',
        'answered_at',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function question()
    {
        return $this->belongsTo(Question::class);
    }

    public function result()
    {
        return $this->belongsTo(AssessmentResult::class, 'assessment_result_id');
    }
}
