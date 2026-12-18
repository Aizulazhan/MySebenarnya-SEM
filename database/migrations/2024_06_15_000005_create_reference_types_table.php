<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReferenceTypesTable extends Migration
{
    public function up()
    {
        Schema::create('reference_types', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'service_type', 'category', or 'platform'
            $table->string('name');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('reference_types');
    }
}
