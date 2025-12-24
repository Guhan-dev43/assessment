<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssessmentResult extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'assessment_id',
        'score',
        'started_at',
        'submitted_at',
    ];

    /**
     * Cast timestamps to Carbon instances
     */
    protected $casts = [
        'started_at'   => 'datetime',
        'submitted_at' => 'datetime',
    ];

    /**
     * The user who took this assessment
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The assessment associated with this result
     */
    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }
}
