<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRecordsLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('logger_records', function (Blueprint $table) {
            $table->increments('id');
            $table->string('type')->default('error');
            $table->string('code')->nullable();
            $table->string('line')->nullable();
            $table->string('file')->nullable();
            $table->text('message')->nullable();
            $table->text('trace')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('logger_records');
    }
}
