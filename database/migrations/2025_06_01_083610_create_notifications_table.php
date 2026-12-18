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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id('notificationID');
            $table->integer('sender');
            $table->enum('senderType', ['user', 'admin', 'agency'])->default('user');
            $table->integer('receiver');
            $table->enum('receiverType', ['user', 'admin', 'agency'])->default('user');            
            $table->foreignId('assignmentID')->constrained('inquiry_assignments', 'assignmentID');
            $table->string('notification_type');// e.g., 'progressNote', 'message'
            $table->string('message');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
