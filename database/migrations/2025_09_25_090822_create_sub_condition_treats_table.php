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
        Schema::create('sub_condition_treats', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('condition_treat_id')->nullable();
            $table->foreign('condition_treat_id')->references('id')->on('condition_treats')->onDelete('cascade');
            $table->string('name')->nullable();
            $table->string('slug')->unique()->nullable();
            $table->string('title')->nullable();
            $table->text('description')->nullable();
            $table->string('banner_image')->nullable();
            $table->text('banner_text')->nullable();
            $table->boolean('is_botox')->nullable();
            $table->boolean('is_dysport')->nullable();
            $table->boolean('is_dermal_fillers')->nullable();
            $table->boolean('is_morpheus')->nullable();
            $table->boolean('is_opus_plasma')->nullable();
            $table->boolean('is_tetra_co2')->nullable();
            $table->boolean('is_clear_lift')->nullable();
            $table->boolean('is_microneedling')->nullable();
            $table->boolean('is_chemical_peels')->nullable();
            $table->boolean('is_custom_facials')->nullable();
            $table->boolean('is_bodytite')->nullable();
            $table->boolean('is_facetite')->nullable();
            $table->boolean('is_accutite')->nullable();
            $table->boolean('is_dyevl')->nullable();
            $table->boolean('is_iv_drip_therapy')->nullable();
            $table->boolean('is_hormone_therapy')->nullable();
            $table->boolean('is_semaglutide')->nullable();
            $table->boolean('is_laser_hair_removal')->nullable();
            $table->boolean('is_laser_tattoo_removal')->nullable();
            $table->boolean('is_nail_fungus_laser_treatment')->nullable();
            $table->boolean('is_hormone_replacement_therapy')->nullable();
            $table->boolean('is_skin_tag_removal')->nullable();
            $table->boolean('is_alma_duo')->nullable();
            $table->boolean('is_prp_hair_restoration')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_condition_treats');
    }
};
