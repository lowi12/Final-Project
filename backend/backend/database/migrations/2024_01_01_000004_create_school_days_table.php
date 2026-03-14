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
            $table->string('day_type', 30);
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('academic_year', 20)->nullable();
            $table->unsignedTinyInteger('semester')->nullable();
            $table->boolean('is_attendance_counted')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_days');
    }
};
