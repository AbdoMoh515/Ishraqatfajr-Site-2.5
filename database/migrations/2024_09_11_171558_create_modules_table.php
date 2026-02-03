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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            // تم تغيير course_id إلى lesson_id
            $table->unsignedBigInteger('lesson_id');
            // تم تغيير الإشارة إلى جدول 'lessons' بدلاً من 'courses'
            $table->foreign('lesson_id')->references('id')->on('lessons')->onDelete('cascade');
            $table->string('name');
            // تم التأكد من أن عمود 'desc' موجود وقابل للقيم الفارغة
            $table->string('desc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};
