<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;
    protected $guarded = []; // يجعل كل الحقول fillable بشكل تلقائي

    public function users(){
        return $this->belongsToMany(User::class,'user_courses');
    }
    public function moduels(){
        return $this->hasMany(Module::class);
    }

    public function lessons(){
        return $this->hasMany(Lesson::class);
    }
    public function courses(){
        return $this->hasMany(Code::class);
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

