<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agencies', function (Blueprint $table) {
            $table->id('agencyID');
            $table->string('profile_photo')->nullable();
            $table->string('username');
            $table->string('agencyType');
            $table->string('email')->unique();
            // Add email verification timestamp field:
            $table->timestamp('email_verified_at')->nullable();
            $table->string('phoneNum');
            $table->string('address');
            $table->string('jurisdiction');
            $table->string('password');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agencies');
    }
};
