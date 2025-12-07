<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccountDeletionRequest extends Model
{
    use HasFactory;

    protected $table = "account_deletion_request";

    protected $fillable = [
      "first_name",
      "last_name",
      "email",
      "phone",
      "description"
    ];

}
