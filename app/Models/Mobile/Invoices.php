<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Invoices extends Model
{
    use HasFactory;

    protected $table = 'invoices';

    protected $fillable = [
        "invoice_number",
        "user_id",
        "amount",
        "vat",
        "total",
        "invoice_id",
        "job_id",
        "status",
        "package",
        "user_id",
        "package"
    ];


    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payments::class, "invoice_id");
    }

    // In the Invoice model
    public function jobs(): BelongsTo
    {
        return $this->belongsTo(EmployerJobs::class, 'job_id', 'id');
    }

}
