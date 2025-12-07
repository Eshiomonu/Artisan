<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomerRating extends Model
{
    use HasFactory;

    public function users(): BelongsTo
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->belongsTo('App\Models\User', 'user_id', 'identity');
    }
}
