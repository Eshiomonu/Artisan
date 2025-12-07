<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgentJobs extends Model
{
    use HasFactory;

    protected $table = 'agent_jobs';
    protected $fillable = ["job_id", "agent_id "];


    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "agent_id", "id");
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(EmployerJobs::class, "job_id", "id");
    }

}
