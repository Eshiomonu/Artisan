<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class EmployerJobs extends Model
{
    use HasFactory;


    public function payments(): BelongsTo
    {
        return $this->belongsTo(Payments::class, "payment_d");
    }

    // In the model where the `hasOne` relationship is defined (e.g., User or another model)
    public function invoice(): HasMany
    {
        return $this->hasMany(Invoices::class);
    }



    public function jobMerging(): HasMany {
        return $this->hasMany(JobMerging::class, "job_id", "id");
    }

    public function categories(): BelongsTo
    {
        return $this->belongsTo('App\Models\Categories', "business_category_id");
    }
    public function users(): BelongsTo
    {
        return $this->belongsTo('App\Models\User', "user_id");
    }
    public function jobAssignedSkills(): BelongsTo
    {
        return $this->belongsTo('App\Models\JobAssignedSkills', "job_id");
    }

}
