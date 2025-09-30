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
        Schema::create('after_before_galleries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('after_before_category_id');
            $table->foreign('after_before_category_id')->references('id')->on('after_before_categories')->onDelete('cascade');
            $table->string('image');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('after_before_galleries');
    }
};
