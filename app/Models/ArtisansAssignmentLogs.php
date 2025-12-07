<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArtisansAssignmentLogs extends Model
{
    use HasFactory;

    protected $table = 'artisans_assignment_log';

    protected $fillable = [
        'artisan_id',
        'employer_id',
        'recruiter_id',
        'identity',
        'job_id',
        "job_merging_id",
        "approved"
    ];


    public function artisan(): BelongsTo {
        return $this->belongsTo('App\Models\User', "artisan_id");
    }

    public function employer(): BelongsTo {
        return $this->belongsTo('App\Models\User', "employer_id");
    }

    public function jobs(): BelongsTo {
        return $this->belongsTo('App\Models\EmployerJobs', "job_id");
    }
    public function recruiter(): BelongsTo {
        return $this->belongsTo('App\Models\User', "recruiter_id");
    }

    public function artisanMerge(): BelongsTo {
        return $this->belongsTo('App\Models\JobMerging', "recruiter_id");
    }
}
