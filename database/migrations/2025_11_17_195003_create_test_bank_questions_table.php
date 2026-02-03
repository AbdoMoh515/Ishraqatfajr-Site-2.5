<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('test_bank_questions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('test_bank_subject_id');
            
            // Your smart column for numbering questions within a subject
            $table->unsignedInteger('question_number'); 
            
            $table->text('question'); // text() for long questions
            $table->timestamps();

            // Foreign key linking to our new test_bank_subjects table
            $table->foreign('test_bank_subject_id')->references('id')->on('test_bank_subjects')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_bank_questions');
    }
};