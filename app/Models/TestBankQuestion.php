<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestBankQuestion extends Model
{
    use HasFactory;

    protected $fillable = ['test_bank_subject_id', 'question_number', 'question'];

    /**
     * Get the test bank subject this question belongs to.
     */
    public function testBankSubject()
    {
        return $this->belongsTo(TestBankSubject::class);
    }

    /**
     * Get the choices for this test bank question.
     */
    public function testBankChoices()
    {
        return $this->hasMany(TestBankChoice::class);
    }

    /**
     * Get the correct choice for this question.
     */
    public function correctChoice()
    {
        // This finds the one choice where is_correct = true
        return $this->hasOne(TestBankChoice::class)->where('is_correct', true);
    }
}