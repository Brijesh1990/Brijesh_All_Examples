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
        Schema::create('orders', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("userid")->unsigned();
            $table->foreign("userid")->references("id")->on("users");

            $table->integer("cartid")->unsigned();
            $table->foreign("cartid")->references("id")->on("carts");
            
            $table->integer("qty");
            $table->integer("subtotal");
            $table->enum('status', ['Confirmed']);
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
        Schema::dropIfExists('orders');
    }
};
