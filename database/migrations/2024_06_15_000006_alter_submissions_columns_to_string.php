<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterSubmissionsColumnsToString extends Migration
{
    public function up()
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->string('service_type_id')->change();
            $table->string('category_id')->change();
            $table->string('platform_id')->change();
        });
    }

    public function down()
    {
        Schema::table('submissions', function (Blueprint $table) {
            $table->integer('service_type_id')->change();
            $table->integer('category_id')->change();
            $table->integer('platform_id')->change();
        });
    }
}
