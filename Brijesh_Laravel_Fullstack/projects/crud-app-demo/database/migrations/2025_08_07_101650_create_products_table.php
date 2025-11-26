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
        Schema::create('products', function (Blueprint $table) {
            $table->increments("id");
            $table->unsignedInteger("category_id");
            $table->foreign("category_id")->references("id")->on("categories")->onDelete('cascade');
            $table->unsignedInteger("subcategory_id");
            $table->foreign("subcategory_id")->references("id")->on("subcategories")->onDelete('cascade');

            $table->string("name");
            $table->text("description");
            $table->decimal("price", 10, 2);
            $table->integer("stock_quantity")->default(0);
            $table->string("image")->nullable();
            $table->boolean("is_active")->default(true);
            $table->boolean("is_featured")->default(false);
            $table->string("sku")->unique()->nullable();
            $table->string("barcode")->unique()->nullable();
            $table->string("brand")->nullable();
            $table->string("color")->nullable();
            $table->string("size")->nullable();
            $table->dateTime("available_from")->nullable();
            $table->dateTime("available_to")->nullable();
            $table->text("specifications")->nullable();
            $table->text("warranty")->nullable();
            $table->text("return_policy")->nullable();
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
        Schema::dropIfExists('products');
    }
};
