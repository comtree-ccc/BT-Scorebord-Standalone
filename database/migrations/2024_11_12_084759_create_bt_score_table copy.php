<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('bt_score', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->bigInteger('agent_id');
            $table->bigInteger('product_id');
            $table->float('score');
            $table->date('day');
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('bt_score');
    }
};
