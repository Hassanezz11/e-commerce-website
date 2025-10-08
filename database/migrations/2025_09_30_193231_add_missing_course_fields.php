<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // Only add these specific course fields if they don't exist
            if (!Schema::hasColumn('products', 'course_link')) {
                $table->string('course_link')->nullable();
            }
            
            if (!Schema::hasColumn('products', 'instructor_name')) {
                $table->string('instructor_name')->nullable();
            }
            
            if (!Schema::hasColumn('products', 'duration')) {
                $table->string('duration')->nullable();
            }
            
            if (!Schema::hasColumn('products', 'level')) {
                $table->string('level')->nullable();
            }
            
            if (!Schema::hasColumn('products', 'total_lessons')) {
                $table->integer('total_lessons')->nullable();
            }
            
            if (!Schema::hasColumn('products', 'certificate_available')) {
                $table->boolean('certificate_available')->default(false);
            }
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'course_link',
                'instructor_name',
                'duration',
                'level',
                'total_lessons',
                'certificate_available'
            ]);
        });
    }
};