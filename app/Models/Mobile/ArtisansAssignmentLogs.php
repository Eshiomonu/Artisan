<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArtisansAssignmentLogs extends Model
{
    use HasFactory;

    protected $table = 'artisans_assignment_log';

    protected $fillable = [
        "artisan_id",
        "job_id",
        "employer_id" ,
        "recruiter_id",
        "job_merging_id" ,
        "approved",
    ];
}
