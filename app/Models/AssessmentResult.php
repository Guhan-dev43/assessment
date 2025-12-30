<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssessmentResult extends Model
{
    protected $fillable = [
        'user_id',
        'assessment_id',
        'score',
        'status',
        'started_at',
        'submitted_at',
        'last_activity_at',
    ];

    protected $casts = [
        'started_at'       => 'datetime',
        'submitted_at'     => 'datetime',
        'last_activity_at' => 'datetime',
    ];

    /* ================= RELATIONSHIPS ================= */

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }

    /* ================= HELPERS ================= */

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function isInProgress(): bool
    {
        return $this->status === 'in_progress';
    }
    public function answers()
{
    return $this->hasMany(AssessmentAnswer::class);
}
}
