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
        Schema::create('product', function (Blueprint $table) {
            $table->id(); // Id
            $table->binary('image'); 
            $table->string('vehicle_name');
            $table->string('kms_run');
            $table->string('owner'); 
            $table->string('years');
            $table->decimal('price', 10, 2);
            $table->string('number_plate');
            $table->string('rc_book_number');
            $table->unsignedBigInteger('seller_id');
            $table->boolean('sold')->default(false);
            $table->timestamps();

          
            $table->foreign('seller_id')->references('id')->on('people')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product');
    }
};
