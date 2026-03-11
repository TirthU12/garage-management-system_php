<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('test_rides', function (Blueprint $table) {
            $table->id();

            $table->foreignId('product_id')
                  ->constrained('product')
                  ->onDelete('cascade');

            $table->foreignId('person_id')
                  ->constrained('people')
                  ->onDelete('cascade');

            $table->date('date');
            $table->time('time');

            $table->string('status')->default('Pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('test_rides');
    }
};
