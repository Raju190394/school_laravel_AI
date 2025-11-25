<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (!Schema::hasColumn('students', 'father_name')) {
                $table->string('father_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('students', 'mother_name')) {
                $table->string('mother_name')->nullable()->after('father_name');
            }
            if (!Schema::hasColumn('students', 'gender')) {
                $table->enum('gender', ['male', 'female', 'other'])->nullable()->after('mother_name');
            }
            if (!Schema::hasColumn('students', 'contact_no')) {
                $table->string('contact_no')->nullable()->after('gender');
            }
            if (!Schema::hasColumn('students', 'photo')) {
                $table->string('photo')->nullable()->after('contact_no');
            }
            if (!Schema::hasColumn('students', 'date_of_birth')) {
                $table->date('date_of_birth')->nullable()->after('photo');
            }
            if (!Schema::hasColumn('students', 'session')) {
                $table->string('session')->nullable()->after('date_of_birth');
            }
            if (!Schema::hasColumn('students', 'roll_no')) {
                $table->string('roll_no')->nullable()->unique()->after('admission_no');
            }
            if (!Schema::hasColumn('students', 'enrollment_no')) {
                $table->string('enrollment_no')->nullable()->unique()->after('roll_no');
            }
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn([
                'father_name',
                'mother_name',
                'gender',
                'contact_no',
                'photo',
                'date_of_birth',
                'session',
                'roll_no',
                'enrollment_no'
            ]);
        });
    }
};
