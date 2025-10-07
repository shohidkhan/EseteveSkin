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
        Schema::create('sub_condition_treat_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sub_condition_treat_id');
            $table->foreign('sub_condition_treat_id')->references('id')->on('sub_condition_treats')->onDelete('cascade');

            $table->string('botox_title')->nullable();
            $table->text('botox_description')->nullable();
            $table->string('botox_image')->nullable();

            $table->string('dysport_title')->nullable();
            $table->text('dysport_description')->nullable();
            $table->string('dysport_image')->nullable();

            $table->string('dermal_fillers_title')->nullable();
            $table->text('dermal_fillers_description')->nullable();
            $table->string('dermal_fillers_image')->nullable();

            $table->string('co2_treatment_title')->nullable();
            $table->text('co2_treatment_description')->nullable();
            $table->string('co2_treatment_image')->nullable();

            $table->string('morpheus_title')->nullable();
            $table->text('morpheus_description')->nullable();
            $table->string('morpheus_image')->nullable();

            $table->string('opus_plasma_title')->nullable();
            $table->text('opus_plasma_description')->nullable();
            $table->string('opus_plasma_image')->nullable();

            $table->string('tetra_co2_title')->nullable();
            $table->text('tetra_co2_description')->nullable();
            $table->string('tetra_co2_image')->nullable();

            $table->string('clear_lift_title')->nullable();
            $table->text('clear_lift_description')->nullable();
            $table->string('clear_lift_image')->nullable();

            $table->string('microneedling_title')->nullable();
            $table->text('microneedling_description')->nullable();
            $table->string('microneedling_image')->nullable();

            $table->string('chemical_peels_title')->nullable();
            $table->text('chemical_peels_description')->nullable();
            $table->string('chemical_peels_image')->nullable();

            $table->string('custom_facials_title')->nullable();
            $table->text('custom_facials_description')->nullable();
            $table->string('custom_facials_image')->nullable();

            $table->string('bodytite_title')->nullable();
            $table->text('bodytite_description')->nullable();
            $table->string('bodytite_image')->nullable();

            $table->string('facetite_title')->nullable();
            $table->text('facetite_description')->nullable();
            $table->string('facetite_image')->nullable();

            $table->string('accutite_title')->nullable();
            $table->text('accutite_description')->nullable();
            $table->string('accutite_image')->nullable();

            $table->string('dyevl_title')->nullable();
            $table->text('dyevl_description')->nullable();
            $table->string('dyevl_image')->nullable();

            $table->string('iv_drip_therapy_title')->nullable();
            $table->text('iv_drip_therapy_description')->nullable();
            $table->string('iv_drip_therapy_image')->nullable();

            $table->string('hormone_therapy_title')->nullable();
            $table->text('hormone_therapy_description')->nullable();
            $table->string('hormone_therapy_image')->nullable();

            $table->string('semaglutide_title')->nullable();
            $table->text('semaglutide_description')->nullable();
            $table->string('semaglutide_image')->nullable();

            $table->string('laser_hair_removal_title')->nullable();
            $table->text('laser_hair_removal_description')->nullable();
            $table->string('laser_hair_removal_image')->nullable();

            $table->string('laser_tattoo_removal_title')->nullable();
            $table->text('laser_tattoo_removal_description')->nullable();
            $table->string('laser_tattoo_removal_image')->nullable();

            $table->string('nail_fungus_laser_treatment_title')->nullable();
            $table->text('nail_fungus_laser_treatment_description')->nullable();
            $table->string('nail_fungus_laser_treatment_image')->nullable();

            $table->string('hormone_replacement_therapy_title')->nullable();
            $table->text('hormone_replacement_therapy_description')->nullable();
            $table->string('hormone_replacement_therapy_image')->nullable();

            $table->string('skin_tag_removal_title')->nullable();
            $table->text('skin_tag_removal_description')->nullable();
            $table->string('skin_tag_removal_image')->nullable();

            $table->string('alma_duo_title')->nullable();
            $table->text('alma_duo_description')->nullable();
            $table->string('alma_duo_image')->nullable();

            $table->string('prp_hair_restoration_title')->nullable();
            $table->text('prp_hair_restoration_description')->nullable();
            $table->string('prp_hair_restoration_image')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_condition_treat_details');
    }
};