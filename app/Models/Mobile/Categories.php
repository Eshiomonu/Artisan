<?php

namespace App\Models\Mobile;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categories extends Model
{
    use HasFactory;


    public function employerJobs(): HasMany
    {
        return $this->hasMany('App\Models\EmployerJobs', "business_category_id");
    }
}
