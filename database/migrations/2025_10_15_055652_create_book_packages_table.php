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
        Schema::create('book_packages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->double('sub_total_amount', 10, 2);
            $table->double('discount_amount', 10, 2)->nullable();
            $table->double('total_amount', 10, 2);
            $table->string('coupon_code')->nullable();
            $table->string('payment_method');
            $table->enum('payment_status',['paid', 'unpaid'])->default('unpaid');
            $table->boolean('is_read')->default(false);
            $table->enum('status',['pending', 'booked', 'canceled','completed','running'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_packages');
    }
};
