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
        Schema::create('sub_services', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('service_id');
            $table->foreign('service_id')->references('id')->on('services')
                    ->cascadeOnDelete()
                    ->cascadeOnUpdate();
            $table->string('name');
            $table->string('banner_image')->nullable();
            $table->text('description')->nullable();
            $table->string('title')->nullable();
            $table->text('sub_title')->nullable();
            $table->boolean('is_definition')->nullable();
            $table->boolean('is_benefits')->nullable();
            $table->boolean('is_candidate')->nullable();
            $table->boolean('is_procedure')->nullable();
            $table->boolean('is_result')->nullable();
            $table->boolean('is_faq')->nullable();
            $table->boolean('is_difference')->nullable();
            $table->boolean('is_consultation')->nullable();
            $table->boolean('is_option')->nullable();
            $table->boolean('is_after_before')->nullable();
            $table->boolean('is_recovery')->nullable();
            $table->boolean('is_choose')->nullable();
            $table->boolean('is_testimonial')->nullable();
            $table->boolean('is_treatment')->nullable();
            $table->boolean('is_how_works')->nullable();
            $table->boolean('is_technology')->nullable();
            $table->boolean('is_process')->nullable();
            $table->boolean('is_versa')->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_services');
    }
};
