<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientNewRequest extends Model
{

    protected $table = "client_new_request";

    protected $guarded = [];

    use HasFactory;
}
