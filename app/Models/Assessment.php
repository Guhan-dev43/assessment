<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Assessment extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    /**
     * Get the skills associated with the assessment
     */
    public function skills()
    {
        return $this->hasMany(Skill::class);
    }

    /**
     * Get the questions for the assessment
     */
    public function questions()
    {
        return $this->hasMany(Question::class);
    }

    /**
     * Get the results for this assessment
     */
    public function results()
    {
        return $this->hasMany(AssessmentResult::class);
    }
}
