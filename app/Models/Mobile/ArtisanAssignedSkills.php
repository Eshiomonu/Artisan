<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArtisanAssignedSkills extends Model
{
    use HasFactory;

    protected $table = 'artisans_assigned_skills';

    protected $fillable = ["user_id", "skills"];


    public function employerRating(): HasMany
    {
        return $this->hasMany('App\Models\SkillAssessmentAverage', "skill_id");
    }
}
