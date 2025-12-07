<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgentLinks extends Model
{
    use HasFactory;

    protected $table = 'agent_links';
    protected $fillable = ["agent_id", "agent_code"];

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "agent_id", "id");
    }
}
