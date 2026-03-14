<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('student_number', 30)->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('middle_name')->nullable();
            $table->string('email')->unique();
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable(); // Male, Female, Other
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('nationality', 50)->nullable();
            $table->string('ethnicity', 50)->nullable();
            $table->string('enrollment_status', 20)->default('active'); // active, graduated, dropped, on_leave
            $table->unsignedTinyInteger('year_level')->default(1);
            $table->string('program_code', 30)->nullable(); // BSIT, BSCS, etc.
            $table->date('enrolled_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
