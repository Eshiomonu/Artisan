<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobAssignedSkills extends Model
{
    use HasFactory;


    public function employerJob(): BelongsTo
    {
        return $this->belongsTo('App\Models\EmployerJobs', "job_id");
    }
}
