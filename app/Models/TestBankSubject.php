<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestBankSubject extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'test_bank_course_id'];

    /**
     * Get the test bank course this subject belongs to.
     */
    public function testBankCourse()
    {
        return $this->belongsTo(TestBankCourse::class);
    }

    /**
     * Get the questions for this test bank subject.
     */
    public function testBankQuestions()
    {
        return $this->hasMany(TestBankQuestion::class);
    }
}