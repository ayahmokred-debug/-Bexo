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
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('first_name');
            $table->string('father_name');
            $table->string('GF_name');
            $table->string('surname');
            $table->string('gender');
            $table->string('phone')->unique();
            $table->string('email')->unique();

            //Address
            $table->string('country');
            $table->string('city');
            $table->string('street');
            $table->string('note')->nullable();
            $table->string('zip_code')->nullable();

            //Business Account
            $table->string('business_account');

            //Brand Detils
            $table->string('brand_name');
            $table->string('brand_photo');

            //Proof of identity
            $table->text('front_view');
            $table->text('back_view');

            //Accounts
            $table->string('paypal_email')->nullable();
            $table->string('payment_token')->nullable();
            $table->string('kurimi_account');
            $table->string('jaip_account')->nullable();

            //Added
            $table->boolean('added')->default(false);

            $table->timestamps();

            $table->foreign('user_id')
                ->references('id')
                ->on('seller_types')
                ->onDelete('set null');
        
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};
