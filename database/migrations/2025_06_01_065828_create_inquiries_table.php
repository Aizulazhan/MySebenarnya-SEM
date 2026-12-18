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
        Schema::create('inquiries', function (Blueprint $table) {
            $table->id('inquiryID');
            $table->foreignId('userID')->constrained('users', 'userID');
            $table->string('title');
            $table->string('evidence');
            $table->date('submissionDate');
            $table->enum('inquiryStatus', ['underReview', 'underInvestigate', 'true', 'fake', 'rejected', 'lackOfInfo'])->default('underInvestigate');
            $table->string('categoryName');
            $table->string('categoryDescription');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiries');
    }
};
