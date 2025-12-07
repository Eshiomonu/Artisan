<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkPhotos extends Model
{
    use HasFactory;

    protected $table = 'work_photos';
    protected $fillable = ["user_id", "photos", "name", "identity"];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }
}
