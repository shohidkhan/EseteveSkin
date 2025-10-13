<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Database\Seeders\CMSSeeder;
use Database\Seeders\TimeSlotSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(BannerSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(BlogSeeder::class);
        $this->call(AboutSeeder::class);
        $this->call(ServiceSeeder::class);
        $this->call(ConditionTreatSeeder::class);
        $this->call(AfterBeforeSeeder::class);
        $this->call(TestimonialSeeder::class);
        $this->call(CMSSeeder::class);
        $this->call(TreatmentSeeder::class);
        $this->call(ProductSeeder::class);
        $this->call(TimeSlotSeeder::class);
        $this->call(AvailabilitySeeder::class);
        $this->call(AvailabilitySlotSeeder::class);
    }
}