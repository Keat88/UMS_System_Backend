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
        Schema::create('student_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('class_rooms')->onDelete('cascade');
            $table->string('academic_year'); // ឧទាហរណ៍៖ "2026-2027"
            $table->integer('year_level');   // ឆ្នាំទី១ (1), ទី២ (2), ទី៣ (3), ទី៤ (4)
            $table->enum('status', ['studying', 'passed', 'failed', 'dropped_out', 'graduated'])->default('studying');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_enrollments');
    }
};
