<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            [
                'name' => 'USA & Canada',
                'image' => 'admin/assets/images/regions/us-canada.jpeg',
                'description' => 'Concise 1-page resume, no photo, DOB or personal info.',
                'status' => 'active',
            ],
            [
                'name' => 'Europe',
                'image' => 'assets/images/regions/europe.webp',
                'description' => 'Flexible format, photo and languages are common.',
                'status' => 'active',
            ],
            [
                'name' => 'Asia',
                'image' => 'assets/images/regions/asia.jpg',
                'description' => 'Often includes photo, DOB, nationality and hobbies.',
                'status' => 'active',
            ],
            [
                'name' => 'Middle East',
                'image' => 'assets/images/regions/middle-east.jpg',
                'description' => 'Photo, DOB, marital status, visa details required.',
                'status' => 'active',
            ],
            [
                'name' => 'Australia & NZ',
                'image' => 'assets/images/regions/aus-nz.jpg',
                'description' => 'Similar to UK, no photo, concise and professional.',
                'status' => 'active',
            ],
        ];

        foreach ($regions as $region) {
            Region::create($region);
        }
    }
}
