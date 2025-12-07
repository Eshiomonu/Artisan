<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAssessmentMerging extends Model
{
    use HasFactory;

    protected $guarded = [];


    protected $cast = [
        'skill_assessment_id' => 'array'
    ];

    public function user(){
        return $this->belongsTo('App\Models\User', "user_id", 'id');
    }
}
