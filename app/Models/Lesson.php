<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lesson extends Model
{
    use HasFactory;
    protected $guarded = []; // يجعل كل الحقول fillable بشكل تلقائي
    public function course(){
        return $this->belongsTo(Course::class);
    }
    public function modules(){
        return $this->hasMany(Module::class);
    }
    public function lessons(){
        return $this->hasMany(Lesson::class);
    }
}
