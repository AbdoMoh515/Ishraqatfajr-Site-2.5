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
        Schema::create('test_bank_choices', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('test_bank_question_id');
            $table->string('choice_text');
            
            // Using your existing confirmed structure
            $table->boolean('is_correct')->default(false); 
            
            $table->timestamps();

            // Foreign key linking to our new test_bank_questions table
            $table->foreign('test_bank_question_id')->references('id')->on('test_bank_questions')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('test_bank_choices');
    }
};