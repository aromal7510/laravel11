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
         Schema::create('students', function (Blueprint $table) {
            $table->id();                              // id INT AUTO_INCREMENT
            $table->string('student_id', 50)->unique(); // student_id VARCHAR(50) UNIQUE
            $table->string('name', 100);               // name VARCHAR(100)
            $table->string('course', 100)->nullable(); // course VARCHAR(100)
            $table->string('phone', 20)->nullable();   // phone VARCHAR(20)
            $table->timestamps();                      // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
