<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AgentIdentification extends Model
{
    use HasFactory;

    protected $table = 'agent_identification';

    protected $fillable = ["identification", "agent_id "];


    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "agent_id", "id");
    }
}
