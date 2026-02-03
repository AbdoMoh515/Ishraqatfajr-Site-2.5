<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestBankChoice extends Model
{
    use HasFactory;

    protected $fillable = ['test_bank_question_id', 'choice_text', 'is_correct'];

    /**
     * Get the test bank question this choice belongs to.
     */
    public function testBankQuestion()
    {
        return $this->belongsTo(TestBankQuestion::class);
    }
}