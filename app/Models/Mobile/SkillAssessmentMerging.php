<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkillAssessmentMerging extends Model
{
    use HasFactory;

    public function user(){
        return $this->belongsTo('App\Models\User', "user_id", 'id');
    }
}
