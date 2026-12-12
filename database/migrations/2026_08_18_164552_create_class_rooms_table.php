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
        Schema::create('class_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('buildings_id')->constrained('buildings')->onDelete('cascade');
            $table->string('room_number'); 
            $table->integer('capacity')->nullable(); 
            $table->string('room_type')->default('theory'); // ប្រភេទបន្ទប់ (theory = បន្ទប់ទ្រឹស្តី, lab = បន្ទប់ពិសោធន៍)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_rooms');
    }
};
