<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            //Types
            $table->unsignedBigInteger('honey_type_id')->nullable();
            $table->unsignedBigInteger('coffee_type_id')->nullable();
            $table->unsignedBigInteger('agro_product_id')->nullable();
            
            $table->string('video');
            $table->unsignedBigInteger('seller_id');
            $table->text('certificates');
            $table->text('tests');
            $table->date('production_date');
            $table->date('expiry_date');
            $table->text('benefits');
            $table->text('warnings');
            $table->text('ntritional_values');
            $table->text('additional_detils')->nullable();
            $table->decimal('product_weight');
            $table->string('quantity');
            $table->decimal('price', 10, 2);
            $table->decimal('discount', 5, 2)->default(0);
            $table->timestamps();

            $table->foreign('honey_type_id')
                ->references('id')
                ->on('honey_types')
                ->onDelete('set null');

            $table->foreign('coffee_type_id')
                ->references('id')
                ->on('coffee_types')
                ->onDelete('set null');

            $table->foreign('agro_product_id')
                ->references('id')
                ->on('agro_products')
                ->onDelete('set null');

            $table->foreign('seller_id')
                ->references('id')
                ->on('sellers')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
