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
        Schema::table('students', function (Blueprint $table) {
            $table->string('student_number')->unique()->after('id');
            $table->string('first_name')->after('student_number');
            $table->string('last_name')->after('first_name');
            $table->string('course')->after('last_name');
            $table->unsignedTinyInteger('year_level')->after('course');
            $table->string('email')->unique()->after('year_level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropUnique(['student_number']);
            $table->dropColumn(['student_number', 'first_name', 'last_name', 'course', 'year_level', 'email']);
        });
    }
};
