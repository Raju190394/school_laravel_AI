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
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('prefix', ['Mr.', 'Dr.', 'Miss', 'Mrs.', 'Prof.']);
            $table->string('name');
            $table->string('father_or_husband_name');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->string('contact', 20);
            $table->string('email')->unique();
            $table->string('qualification');
            $table->string('specialization');
            $table->string('photo')->nullable();
            $table->foreignId('position_id')->constrained('positions')->onDelete('restrict');
            $table->decimal('salary', 10, 2)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
