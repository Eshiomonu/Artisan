<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payments extends Model
{
    use HasFactory;

    protected $guarded = [];

    protected $table = 'payments';

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoices::class, "invoice_id");
    }
}
