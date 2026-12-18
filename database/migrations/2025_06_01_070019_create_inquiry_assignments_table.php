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
        Schema::create('inquiry_assignments', function (Blueprint $table) {
            $table->id('assignmentID');
            $table->foreignId('adminID')->constrained('administrators', 'adminID');
            $table->foreignId('inquiryID')->constrained('inquiries', 'inquiryID');
            $table->foreignId('agencyID')->constrained('agencies', 'agencyID');
            $table->date('assignDate');
            $table->string('comments');
            $table->string('assignmentStatus');// e.g., 'true', 'false'
            $table->string('rejectionReason');
            $table->text('note');
            $table->string('file_path')->nullable();
            $table->string('explanation');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inquiry_assignments');
    }
};
