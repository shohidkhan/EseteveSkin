<?php

namespace Database\Seeders;

use App\Models\SystemSetting;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SystemSetting::insert([
            [
                'id' => 1,
                'title' => 'The Title',
                'email' => 'info@estevezaesthetics.com',
                'phone' => '+1 800 123 4567',
                'system_name' => 'Laravel Stater Kit',
                'copyright_text' => 'Copyright © 2017 - 2024 DESIGN AND DEVELOPED BY ❤️',
                'opening_time_one' => 'Mon-Sat : 12pm- 6pm',
                'opening_time_two' => 'Friday : 12pm- 6pm',
                'logo' => 'backend/images/logo.png',
                'footer_logo' => 'backend/images/footer_logo.png',
                'favicon' => 'backend/images/favicon.svg',
                'address' => 'Glo & Sparkle Aesthetics & MedSpe 10607 Quaker Ave Suite 103 Lubbock, TX 79424',
                'created_at' => Carbon::now(),
            ],
        ]);
    }
}
