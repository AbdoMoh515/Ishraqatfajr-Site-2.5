<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('faculty_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('study_year_id')->nullable()->constrained()->onDelete('set null');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('faculty_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('study_year_id')->nullable()->constrained('study_years')->onDelete('set null');
        });

    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropColumn('faculty_id');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['study_year_id']);
            $table->dropColumn(['faculty_id', 'study_year_id']);
        });

    }
};
