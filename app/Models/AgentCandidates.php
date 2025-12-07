<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgentCandidates extends Model
{
    use HasFactory;

    protected $table = 'agent_candidates';
    protected $fillable = ["agent_id", "candidate_id"];

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "candidate_id", "id");
    }
    public function job_mergings(): BelongsTo
    {
        return $this->belongsTo(JobMerging::class, "candidate_id", "id");
    }
}
