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
        Schema::create('inquiry_progress', function (Blueprint $table) {
            $table->id('progress_id');
            $table->foreignId('assignmentID')->constrained('inquiry_assignments', 'assignmentID');
            $table->foreignId('inquiryID')->constrained('inquiries', 'inquiryID');
            $table->integer('userID');
            $table->datetime('updateAt');
            $table->string('updateBy');
            $table->enum('tempStatus', ['underReview', 'underInvestigate', 'true', 'fake', 'rejected', 'lackOfInfo'])->default('underInvestigate');
            $table->string('officerName');
            $table->text('action');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_progress');
    }
};
