<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_days', function (Blueprint $table) {
            $table->id();
            $table->date('date')->unique();
            $table->string('day_type', 30); // class_day, holiday, event, suspension, weekend
            $table->string('title')->nullable();       // e.g. "Christmas Day", "Foundation Day"
            $table->text('description')->nullable();
            $table->string('academic_year', 20)->nullable(); // e.g. 2024-2025
            $table->unsignedTinyInteger('semester')->nullable(); // 1 or 2
            $table->boolean('is_attendance_counted')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_days');
    }
};
