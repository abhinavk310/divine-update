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
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('package_id')->nullable();
            $table->string('heading', 255)->nullable();
            $table->string('stay', 255)->nullable();
            $table->string('price', 255)->nullable();
            $table->string('image_one', 255)->nullable();
            $table->string('image_two', 255)->nullable();
            $table->string('image_three', 255)->nullable();
            $table->char('status', 1)->default(1)->comment('1:enable,2:disable');
            $table->boolean('is_featured')->default(0)->comment('0: no, 1: yes');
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
        Schema::dropIfExists('tours');
    }
};
