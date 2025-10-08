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
        Schema::create('sub_service_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sub_service_id');
            $table->foreign('sub_service_id')->references('id')->on('sub_services')
                ->cascadeOnDelete()
                ->cascadeOnUpdate();
            $table->string('definition_title')->nullable();
            $table->string('definition_sub_title')->nullable();
            $table->text('definition_description')->nullable();
            $table->string('definition_image')->nullable();

            $table->string('benefits_title')->nullable();
            $table->string('benefits_sub_title')->nullable();
            $table->text('benefits_description')->nullable();
            $table->string('benefits_image')->nullable();

            $table->string('candidate_title')->nullable();
            $table->string('candidate_sub_title')->nullable();
            $table->text('candidate_description')->nullable();
            $table->string('candidate_image')->nullable();

            $table->string('procedure_title')->nullable();
            $table->string('procedure_sub_title')->nullable();
            $table->text('procedure_description')->nullable();
            $table->string('procedure_image')->nullable();

            $table->string('result_title')->nullable();
            $table->string('result_sub_title')->nullable();
            $table->text('result_description')->nullable();
            $table->string('result_image')->nullable();

            $table->string('consultation_title')->nullable();
            $table->string('consultation_sub_title')->nullable();
            $table->text('consultation_description')->nullable();
            $table->string('consultation_image')->nullable();

            $table->string('option_title')->nullable();
            $table->string('option_sub_title')->nullable();
            $table->text('option_description')->nullable();
            $table->string('option_image')->nullable();

            $table->string('after_before_title')->nullable();
            $table->string('after_before_sub_title')->nullable();
            $table->string('after_before_image_1')->nullable();
            $table->string('after_before_image_2')->nullable();
            $table->string('after_before_image_3')->nullable();

            $table->string('testimonial_title')->nullable();
            $table->string('testimonial_sub_title')->nullable();

            $table->string('recovery_title')->nullable();
            $table->string('recovery_sub_title')->nullable();
            $table->text('recovery_description')->nullable();
            $table->string('recovery_image')->nullable();

            $table->string('choose_title')->nullable();
            $table->string('choose_sub_title')->nullable();
            $table->text('choose_description')->nullable();
            $table->string('choose_image')->nullable();

            $table->string('treatment_title')->nullable();
            $table->string('treatment_sub_title')->nullable();
            $table->text('treatment_description')->nullable();
            $table->string('treatment_image')->nullable();

            $table->string('difference_title')->nullable();
            $table->string('difference_sub_title')->nullable();
            $table->text('difference_description')->nullable();
            $table->string('difference_image')->nullable();

            $table->string('versa_title')->nullable();
            $table->string('versa_sub_title')->nullable();
            $table->text('versa_description')->nullable();
            $table->string('versa_image')->nullable();

            $table->string('technology_title')->nullable();
            $table->string('technology_sub_title')->nullable();
            $table->text('technology_description')->nullable();
            $table->string('technology_image')->nullable();

            $table->string('process_title')->nullable();
            $table->string('process_sub_title')->nullable();
            $table->text('process_description')->nullable();
            $table->string('process_image')->nullable();

            $table->string('how_works_title')->nullable();
            $table->string('how_works_sub_title')->nullable();
            $table->text('how_works_description')->nullable();
            $table->string('how_works_image')->nullable();

            $table->string('others_title')->nullable();
            $table->string('others_sub_title')->nullable();
            $table->text('others_description')->nullable();
            $table->string('others_image')->nullable();

            $table->string('others2_title')->nullable();
            $table->string('others2_sub_title')->nullable();
            $table->text('others2_description')->nullable();
            $table->string('others2_image')->nullable();


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_service_details');
    }
};