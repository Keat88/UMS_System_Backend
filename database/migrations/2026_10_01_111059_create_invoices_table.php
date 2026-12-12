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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('students')->onDelete('cascade');
            $table->string('title'); // ឧ. "Year 1 - Semester 1 Tuition Fee"
            $table->decimal('amount', 10, 2);       // ទឹកប្រាក់ត្រូវបង់សរុប
            $table->decimal('paid_amount', 10, 2)->default(0); // ទឹកប្រាក់បានបង់រួច
            $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid'); // ស្ថានភាពបង់ប្រាក់
            $table->date('due_date'); // កាលបរិច្ឆេទកំណត់បង់ប្រាក់
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
