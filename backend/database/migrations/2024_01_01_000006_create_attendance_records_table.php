<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendance_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('school_day_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('present'); // present, absent, late, excused
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->unique(['student_id', 'school_day_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendance_records');
    }
};
