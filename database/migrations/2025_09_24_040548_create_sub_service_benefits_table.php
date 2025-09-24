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
        Schema::create('sub_service_benefits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sub_service_id');
            $table->foreign('sub_service_id')->references('id')->on('sub_services')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
            $table->string('benefit_title')->nullable();
            $table->string('benefit_sub_title')->nullable();
            $table->text('benefit_description')->nullable();
            $table->string('benefit_icon')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_service_benefits');
    }
};
