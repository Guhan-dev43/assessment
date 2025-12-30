<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    /**
     * Fields that can be mass assigned
     */
    protected $fillable = [
        'name',
        'email',
        'google_id',
        'avatar',
        'role',
        'resume_score',
        'is_allowed',     // ✅ ADDED
    ];

    /**
     * Fields that should be hidden
     */
    protected $hidden = [
        'remember_token',
    ];

    /**
     * Attribute casting
     */
    protected $casts = [
        'is_allowed' => 'boolean', // ✅ IMPORTANT
    ];

    /**
     * Role helper methods
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCandidate(): bool
    {
        return $this->role === 'candidate';
    }

    /**
     * Relationships
     */
    public function assessmentResults()
    {
        return $this->hasMany(\App\Models\AssessmentResult::class);
    }
}
