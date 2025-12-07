<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAssessmentAverage extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function user(){
        return $this->belongsTo('App\Models\User', "user_id", 'id');
    }


    public function artisansAssignedSkills(){
        return $this->belongsTo('App\Models\ArtisansAssignedSkills', "skill_id", 'id');
    }
}
