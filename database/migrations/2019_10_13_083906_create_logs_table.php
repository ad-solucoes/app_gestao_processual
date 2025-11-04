<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('logs', function (Blueprint $table) {
            $table->bigIncrements('log_id');
            $table->integer('log_tipo')->length(1);
            $table->dateTime('log_data');
            $table->string('log_descricao', 255);
            $table->bigInteger('log_usuario_id')->unsigned();
            $table->ipAddress('log_ip_origem');

            $table->softDeletes();

            $table->foreign('log_usuario_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('logs');
    }
}
