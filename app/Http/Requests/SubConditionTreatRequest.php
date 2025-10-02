<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SubConditionTreatRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'botox_title' => 'nullable|string|max:255',
            'botox_description' => 'nullable|string',
            'botox_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for dysport
            'dysport_title' => 'nullable|string|max:255',
            'dysport_description' => 'nullable|string',
            'dysport_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for dermal fillers
            'dermal_fillers_title' => 'nullable|string|max:255',
            'dermal_fillers_description' => 'nullable|string',
            'dermal_fillers_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for morpheus
            'morpheus_title' => 'nullable|string|max:255',
            'morpheus_description' => 'nullable|string',
            'morpheus_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for opus plasma
            'opus_plasma_title' => 'nullable|string|max:255',
            'opus_plasma_description' => 'nullable|string',
            'opus_plasma_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for 	tetra_co2
            'tetra_co2_title' => 'nullable|string|max:255',
            'tetra_co2_description' => 'nullable|string',
            'tetra_co2_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for clear lift
            'clear_lift_title' => 'nullable|string|max:255',
            'clear_lift_description' => 'nullable|string',
            'clear_lift_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for microneedling
            'microneedling_title' => 'nullable|string|max:255',
            'microneedling_description' => 'nullable|string',
            'microneedling_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for chemical_peels
            'chemical_peels_title' => 'nullable|string|max:255',
            'chemical_peels_description' => 'nullable|string',
            'chemical_peels_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for 	custom_facials
            'custom_facials_title' => 'nullable|string|max:255',
            'custom_facials_description' => 'nullable|string',
            'custom_facials_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for bodytite
            'bodytite_title' => 'nullable|string|max:255',
            'bodytite_description' => 'nullable|string',
            'bodytite_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for accutite
            'accutite_title' => 'nullable|string|max:255',
            'accutite_description' => 'nullable|string',
            'accutite_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for dyevl
            'dyevl_title' => 'nullable|string|max:255',
            'dyevl_description' => 'nullable|string',
            'dyevl_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for 	iv_drip_therapy
            'iv_drip_therapy_title' => 'nullable|string|max:255',
            'iv_drip_therapy_description' => 'nullable|string',
            'iv_drip_therapy_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for hormone_therapy
            'hormone_therapy_title' => 'nullable|string|max:255',
            'hormone_therapy_description' => 'nullable|string',
            'hormone_therapy_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for semaglutide
            'semaglutide_title' => 'nullable|string|max:255',
            'semaglutide_description' => 'nullable|string',
            'semaglutide_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for laser_hair_removal
            'laser_hair_removal_title' => 'nullable|string|max:255',
            'laser_hair_removal_description' => 'nullable|string',
            'laser_hair_removal_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for laser_tattoo_removal
            'laser_tattoo_removal_title' => 'nullable|string|max:255',
            'laser_tattoo_removal_description' => 'nullable|string',
            'laser_tattoo_removal_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // same for nail_fungus_laser_treatment
            'nail_fungus_laser_treatment_title' => 'nullable|string|max:255',
            'nail_fungus_laser_treatment_description' => 'nullable|string',
            'nail_fungus_laser_treatment_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

            // hormone_replacement_therapy
            'hormone_replacement_therapy_title' => 'nullable|string|max:255',
            'hormone_replacement_therapy_description' => 'nullable|string',
            'hormone_replacement_therapy_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',

        ];
    }
}
