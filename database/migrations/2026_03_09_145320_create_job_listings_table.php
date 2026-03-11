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
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('location');
            $table->date('duration_start')->nullable();
            $table->date('duration_end')->nullable();
            $table->string('experience')->nullable();
            $table->string('working_hours')->nullable();
            $table->string('schedule')->nullable();
            $table->string('sector')->nullable();
            $table->integer('staff_min')->default(1);
            $table->integer('staff_max')->default(1);
            $table->string('employer_name')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};
