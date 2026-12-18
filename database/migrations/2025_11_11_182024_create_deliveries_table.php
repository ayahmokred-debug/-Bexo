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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('purchase_id');

            $table->unsignedBigInteger('delivery_representative_id')->nullable();

            //Address
            $table->string('country');
            $table->string('city');
            $table->string('street');
            $table->string('note')->nullable();
            $table->string('zip_code')->nullable();

            $table->boolean('delivered')->default(false);

            $table->decimal('delivery_cost', 10, 2)->nullable();

            $table->timestamps();

            $table->foreign('purchase_id')
                ->references('id')->on('purchases')
                ->onDelete('cascade');

            $table->foreign('delivery_representative_id')
                ->references('id')->on('delivery_representatives')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
