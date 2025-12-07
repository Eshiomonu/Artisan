<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployerJobs extends Model
{
    use HasFactory;

    /**
     * @var mixed|null
     */
    protected $user_id;
    /**
     * @var mixed
     */
    protected $job_title;
    /**
     * @var mixed
     */
    protected $firstname;
    /**
     * @var mixed
     */
    protected $lastname;
    /**
     * @var mixed
     */
    protected $email;
    /**
     * @var mixed
     */
    protected $phone;
    /**
     * @var mixed
     */
    protected $industry;
    /**
     * @var mixed
     */
    protected $position;
    /**
     * @var mixed
     */
    protected $hire_type;
    /**
     * @var mixed
     */
    protected $quantity;
    /**
     * @var mixed|string
     */
    protected $age_range;
    /**
     * @var mixed
     */
    protected $job_description;
    /**
     * @var mixed
     */
    protected $experience;
    /**
     * @var mixed
     */
    protected $level_of_education;
    /**
     * @var mixed
     */
    protected $it_skills;
    /**
     * @var mixed
     */
    protected $basic_salary;
    /**
     * @var mixed
     */
    protected $allowances;
    /**
     * @var mixed
     */
    protected $state;
    /**
     * @var mixed
     */
    protected $city;
    /**
     * @var mixed
     */
    protected $application_deadline;
    /**
     * @var mixed
     */
    protected $gender;
    /**
     * @var mixed
     */
    protected $office_address;
    /**
     * @var mixed
     */
    protected $identity;

    public function job_mergings(): BelongsTo
    {
        return $this->belongsTo(JobMerging::class, "job_id");
    }
    public function recruiters(): BelongsTo
    {
        return $this->belongsTo(Recruiters::class, "recruiter_id");
    }
    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoices::class, "job_id");
    }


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
    public function jobAssignedSkills(): HasMany
    {
        return $this->hasMany('App\Models\JobAssignedSkills', "job_id");
    }

}
