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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('stu_id');
            $table->enum('book_name', ['Science', 'Maths', 'Histroy']);
            $table->enum('book_type', ['Si-Fi', 'Calculation', 'Ancient']);
            $table->foreign('stu_id')->references('stu_id')->on('students');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
