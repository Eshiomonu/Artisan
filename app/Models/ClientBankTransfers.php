<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClientBankTransfers extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'payments';

    protected $fillable = [
        "currency",
        "no_of_candidate",
        "payment_method",
        "bank",
        "phone",
        "package",
        "depositor_name",
        "payment_gateway",
        "amount",
        "balance",
        "percentage",
        "total",
        "location",
        "teller",
        "purchase_date",
        "phone",
        "email",
        "user_id",
        "trx_id",
    ];

}
