<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AvailabilitySlotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('availability_slots')->insert([
            ['availability_id' => 1, 'time_slot_id' => 1, 'status' => 'available'],
            ['availability_id' => 1, 'time_slot_id' => 2, 'status' => 'booked'],
            ['availability_id' => 1, 'time_slot_id' => 3, 'status' => 'available'],
            ['availability_id' => 1, 'time_slot_id' => 4, 'status' => 'available'],

            ['availability_id' => 2, 'time_slot_id' => 37, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 38, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 39, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 40, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 41, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 42, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 43, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 44, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 45, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 46, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 47, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 48, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 49, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 50, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 51, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 52, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 53, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 54, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 55, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 56, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 57, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 58, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 59, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 60, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 61, 'status' => 'booked'],
            ['availability_id' => 2, 'time_slot_id' => 62, 'status' => 'booked'],

            ['availability_id' => 2, 'time_slot_id' => 63, 'status' => 'available'],
            ['availability_id' => 2, 'time_slot_id' => 64, 'status' => 'available'],
            ['availability_id' => 2, 'time_slot_id' => 65, 'status' => 'available'],
            ['availability_id' => 2, 'time_slot_id' => 66, 'status' => 'available'],
            ['availability_id' => 2, 'time_slot_id' => 67, 'status' => 'available'],

            ['availability_id' => 3, 'time_slot_id' => 37, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 38, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 39, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 40, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 41, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 42, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 43, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 44, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 45, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 46, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 47, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 48, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 49, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 50, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 51, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 52, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 53, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 54, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 55, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 56, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 57, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 58, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 59, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 60, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 61, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 62, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 63, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 64, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 65, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 66, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 67, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 68, 'status' => 'available'],
            ['availability_id' => 3, 'time_slot_id' => 69, 'status' => 'available'],
        ]);
    }
}