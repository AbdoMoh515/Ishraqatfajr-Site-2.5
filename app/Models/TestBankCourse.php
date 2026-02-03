<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestBankCourse extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'study_year_id'];

    /**
     * Get the study year this test bank course belongs to.
     */
    public function studyYear()
    {
        return $this->belongsTo(StudyYear::class);
    }

    /**
     * Get the subjects for this test bank course.
     */
    public function testBankSubjects()
    {
        return $this->hasMany(TestBankSubject::class);
    }
}