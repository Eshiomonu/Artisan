<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientBankTransfers extends Model
{
    use HasFactory;

    protected $table = 'payments';
    protected $guarded = [];
}
