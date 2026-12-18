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
        Schema::create('shippings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_id');

            $table->unsignedBigInteger('shipping_company_id')->nullable();

            $table->string('from_city');
            $table->string('to_city');

            //Address
            $table->string('country');
            $table->string('city');
            $table->string('street');
            $table->string('note')->nullable();
            $table->string('zip_code')->nullable();

            $table->string('tracking_number')->nullable();

            $table->boolean('delivered')->default(false);

            $table->decimal('shipping_cost', 10, 2)->nullable();

            $table->timestamps();

            $table->foreign('purchase_id')
                ->references('id')->on('purchases')
                ->onDelete('cascade');

            $table->foreign('shipping_company_id')
                ->references('id')->on('shipping_companies')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shippings');
    }
};
