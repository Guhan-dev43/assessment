<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'assessment_id',
        'skill_name',
    ];

    /**
     * The assessment this skill belongs to
     */
    public function assessment()
    {
        return $this->belongsTo(Assessment::class);
    }
}
