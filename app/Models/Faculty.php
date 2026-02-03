<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function studyYears()
    {
        return $this->hasMany(StudyYear::class);
    }

    public function courses()
    {
        return $this->hasMany(Course::class);
    }
}
