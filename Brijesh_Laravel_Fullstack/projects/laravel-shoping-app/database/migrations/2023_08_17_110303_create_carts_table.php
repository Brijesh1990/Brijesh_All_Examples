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
        Schema::create('carts', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("userid")->unsigned();
            $table->foreign("userid")->references("id")->on("users");
            $table->integer("pid")->unsigned();
            $table->foreign("pid")->references("id")->on("products");
            $table->integer("offerprice");
            $table->integer("subtotal");
            $table->enum('status', ['Pending']);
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
        Schema::dropIfExists('carts');
    }
};
