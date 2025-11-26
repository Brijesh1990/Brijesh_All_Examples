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
        Schema::create('addemployees', function (Blueprint $table) {
            $table->increments("id");
            $table->string("firstname");
            $table->string("lastname");
            $table->string("email");
            $table->string("password");
            $table->string("gender");
            $table->bigInteger("phone");
            $table->integer("countryid")->unsigned();
            $table->foreign("countryid")->references("id")->on("countries");
            $table->integer("stateid")->unsigned();
            $table->foreign("stateid")->references("id")->on("states");
            $table->integer("cityid")->unsigned();
            $table->foreign("cityid")->references("id")->on("cities");
            $table->text("address");
          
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
        Schema::dropIfExists('addemployees');
    }
};
