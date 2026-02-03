<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = []; // يجعل كل الحقول fillable بشكل تلقائي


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
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function courses(){
        return $this->belongsToMany(Course::class,'user_courses');
    }
    public function answers()
    {
        return $this->hasMany(Answer::class); // المستخدم لديه العديد من الإجابات
    }
    public function vistedSection()
    {
        return $this->hasMany(VisitedSection::class); // المستخدم لديه العديد من الإجابات
    }
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }
    
    public function studyYear()
    {
        return $this->belongsTo(StudyYear::class);
    }
    
}

