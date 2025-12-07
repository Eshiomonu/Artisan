<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HireMe extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $table = 'hire_me';
}
