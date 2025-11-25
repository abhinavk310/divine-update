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
        Schema::create('itinerary_forms', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('package_id')->nullable();
              $table->string('date', 255)->nullable();
              $table->string('adult', 255)->nullable();
              $table->string('children', 255)->nullable();
              $table->string('package_select', 255)->nullable();
              $table->string('name', 255)->nullable();
              $table->string('phone', 255)->nullable();
              $table->string('email', 255)->nullable();
              $table->string('message', 255)->nullable();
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
        Schema::dropIfExists('itinerary_forms');
    }
};
