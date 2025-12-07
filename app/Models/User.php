<?php

namespace App\Models;

use App\Models\Mobile\Chat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;


    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'job_preference',
        'hired',
        'hired_date'
    ];

    public function category(): HasOne
    {
        return $this->hasOne(Category::class, 'business_category', 'id');
    }
    public function chats(): HasMany
    {
        return $this->hasMany(Chat::class, 'created_by');
    }
    public function interviewedJobSeekersJobs()
    {
        return $this->hasManyThrough(
            \App\Models\JobMerging::class,
            \App\Models\AgentCandidates::class,
            'agent_id',        // agent_candidates.agent_id
            'user_id',         // jobs.user_id (job seeker's ID)
            'id',              // users.id (agent's ID)
            'candidate_id'    // agent_candidates.job_seeker_id
        )->where('job_mergings.approved', 4);
    }

    public function agent_candidates()
    {
        return $this->hasMany(AgentCandidates::class, "agent_id", "id");
    }

    public function job_mergings()
    {
        return $this->hasMany(JobMerging::class, "user_id", "id");
    }


    public function approvedJobSeekersJobs()
    {
        return $this->hasManyThrough(
            \App\Models\JobMerging::class,
            \App\Models\AgentCandidates::class,
            'agent_id',        // agent_candidates.agent_id
            'user_id',         // jobs.user_id (job seeker's ID)
            'id',              // users.id (agent's ID)
            'candidate_id'    // agent_candidates.job_seeker_id
        )->where('job_mergings.approved', 5);
    }

    public function appliedJobSeekersJobs()
    {
        return $this->hasManyThrough(
            \App\Models\JobMerging::class,
            \App\Models\AgentCandidates::class,
            'agent_id',        // agent_candidates.agent_id
            'user_id',         // jobs.user_id (job seeker's ID)
            'id',              // users.id (agent's ID)
            'candidate_id'    // agent_candidates.job_seeker_id
        )->where('job_mergings.approved', 0);
    }
    public function rejectedJobSeekersJobs()
    {
        return $this->hasManyThrough(
            \App\Models\JobMerging::class,
            \App\Models\AgentCandidates::class,
            'agent_id',        // agent_candidates.agent_id
            'user_id',         // jobs.user_id (job seeker's ID)
            'id',              // users.id (agent's ID)
            'candidate_id'    // agent_candidates.job_seeker_id
        )->where('job_mergings.approved', 2);
    }
    public function screenedJobSeekersJobs()
    {
        return $this->hasManyThrough(
            \App\Models\JobMerging::class,
            \App\Models\AgentCandidates::class,
            'agent_id',        // agent_candidates.agent_id
            'user_id',         // jobs.user_id (job seeker's ID)
            'id',              // users.id (agent's ID)
            'candidate_id'    // agent_candidates.job_seeker_id
        )->where('job_mergings.approved', 1);
    }

    public function agentIdentification(): HasMany
    {
        return $this->hasMany(AgentIdentification::class, "agent_id", "id");
    }

    public function agent_link(): HasOne
    {
        return $this->hasOne(AgentLinks::class, "agent_id", "id");
    }
    public function isAdmin(): string
    {
        return $this->role === 'Admin'; // Assuming you have a role attribute
    }

    public function isDeveloper(): string
    {
        return $this->role === 'Developer'; // Assuming you have a role attribute
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function agentJobs(): HasMany
    {
        return $this->hasMany(AgentJobs::class, "agent_id", "id");
    }
    public function workPhotos(): HasMany
    {
        return $this->hasMany(WorkPhotos::class, "user_id", "id");
    }
    public function employerJobs(): HasMany
    {
        return $this->hasMany(EmployerJobs::class, "user_id");
    }
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoices::class, "user_id");
    }

    public function agentCandidates(): HasOne
    {
        return $this->hasOne(AgentCandidates::class, "agent_id", "id");
    }
    public function artisanlogs(): HasMany{
        return $this->hasMany(ArtisansAssignmentLogs::class);
    }

    public function employerlogs(): HasMany{
        return $this->hasMany(ArtisansAssignmentLogs::class);
    }


    public function ArtisanServices(){
        return $this->belongsTo(ArtisanServices::class);
    }

    public function questions(){
        return $this->hasMany('App\Models\Questions','user_id','id');
    }

    public function SkillAssessmentMerging(){
        return $this->hasMany('App\Models\SkillAssessmentMerging');
    }
    public function SkillAssessmentAverage(){
        return $this->hasMany('App\Models\SkillAssessmentAverage');
    }

    public function subscriptions(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\Subscriptions');
    }
    public function survey(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\Survey');
    }

    public function blockedCandidate(): HasMany
    {
        return $this->hasMany('App\Models\BlockMessage');
    }

    public function notes(): HasMany
    {
        return $this->hasMany('App\Models\ArtisanNotes', "recruiter_id", "id");
    }


    public function artisansAssignedSkills(): HasMany {
        return $this->hasMany('App\Models\ArtisansAssignedSkills', "user_id", 'id');
    }
    public function skillAssessmentsMergings(): HasMany {
        return $this->hasMany('App\Models\SkillAssessmentsMergings', "user_id", 'id');
    }
}
