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
        Schema::create('dashboard_banners', function (Blueprint $table) {
            $table->id();
            $table->string('image_path'); // مسار الصورة
            $table->string('title')->nullable(); // عنوان البانر (اختياري)
            $table->text('description')->nullable(); // وصف البانر (اختياري)
            
            // مفاتيح خارجية اختيارية للربط بالكلية والسنة الدراسية
            $table->foreignId('faculty_id')->nullable()->constrained('faculties')->onDelete('set null');
            $table->foreignId('study_year_id')->nullable()->constrained('study_years')->onDelete('set null');
            
            // لتحديد البانر الافتراضي العام
            $table->boolean('is_default')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_banners');
    }
};
