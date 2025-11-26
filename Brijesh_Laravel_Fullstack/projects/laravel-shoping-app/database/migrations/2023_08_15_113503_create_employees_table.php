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
        Schema::create('employees', function (Blueprint $table) {
            $table->increments("id");
            $table->integer("depid")->unsigned();
            $table->foreign("depid")->references("id")->on("department");
            $table->integer("companyid")->unsigned();
            $table->foreign("companyid")->references("id")->on("componies");
            $table->string("empname");
            $table->string("photo");
            $table->string("name");
            $table->string("password");
            $table->bigInteger("phone");
            $table->string("gender");
            $table->string("hobby");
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
        Schema::dropIfExists('employees');
    }
};
