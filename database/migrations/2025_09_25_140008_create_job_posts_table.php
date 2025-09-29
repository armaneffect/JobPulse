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
        Schema::create('job_posts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('companie_id')->constrained()->onDelete('cascade'); // কোন কোম্পানি পোস্ট করেছে
            $table->string('title');          // Job Title
            $table->text('description');      // Job Description
            $table->string('location');       // Job Location
            $table->string('type')->nullable();           // Job Type
            $table->integer('min_salary')->nullable(); // Salary
            $table->integer('max_salary')->nullable(); // Salary
            $table->date('last_date')->nullable(); // Apply Last Date

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_posts');
    }
};
