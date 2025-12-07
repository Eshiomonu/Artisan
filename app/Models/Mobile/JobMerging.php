<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobMerging extends Model
{
    use HasFactory;


    public function employerJob(): HasMany
    {
        return $this->hasMany(EmployerJobs::class, "job_id", "id");
    }
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id", "id");
    }
}
