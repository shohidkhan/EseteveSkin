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
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('banner_image')->nullable();
            $table->text('banner_text')->nullable();
            $table->text('description')->nullable();
            $table->string('title')->nullable();
            $table->text('sub_title')->nullable();
            $table->boolean('is_definition')->default(0);
            $table->boolean('is_benefits')->default(0);
            $table->boolean('is_candidate')->default(0);
            $table->boolean('is_procedure')->default(0);
            $table->boolean('is_result')->default(0);
            $table->boolean('is_faq')->default(0);
            $table->boolean('is_difference')->default(0);
            $table->boolean('is_consultation')->default(0);
            $table->boolean('is_option')->default(0);
            $table->boolean('is_after_before')->default(0);
            $table->boolean('is_recovery')->default(0);
            $table->boolean('is_choose')->default(0);
            $table->boolean('is_testimonial')->default(0);
            $table->boolean('is_treatment')->default(0);
            $table->boolean('is_how_works')->default(0);
            $table->boolean('is_technology')->default(0);
            $table->boolean('is_process')->default(0);
            $table->boolean('is_versa')->default(0);
            $table->boolean('is_others')->default(0);
            $table->boolean('is_others2')->default(0);
            $table->boolean('is_type')->default(0);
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
