<?php

namespace App\Models\Mobile;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Message;
use App\Notifications\MessageSent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */

    protected  $guarded = [];


    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function conversations(): BelongsToMany
    {
        return $this->belongsToMany(Conversation::class)->withTimestamps();
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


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
        return $this->hasMany('App\Models\SkillAssessmentAverage', 'user_id','id');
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
    public function employerJob(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\EmployerJobs');
    }
    public function awardsAndCertificates(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\AwardsAndCertificates', 'user_id');
    }
    public function education(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\Education', 'user_id');
    }

    public function experience(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\Experience', 'user_id');
    }

    public function artisanAssignedSkills(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\ArtisansAssignedSkills', 'user_id');
    }

    public function customerRating(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\CustomerRating', 'user_id', 'identity');
    }
    public function jobMerging(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\JobMerging', 'user_id');
    }
    public function chats(): HasMany
    {
        // return $this->belongsTo('Model', 'foreign_key', 'owner_key');
        return $this->hasMany('App\Models\Chat', 'created_by');
    }

    public function routeNotificationForOneSignal()
    {
        return ['tags'=>['key'=>'userId','relation'=>'=','value'=> 1]];
    }
    public function sendNewMessageNotification(array $data): void
    {
        // Debug the incoming data
        Log::info('Notification Data: ' . json_encode($data));

        $this->notify(new MessageSent($data));
    }



}
