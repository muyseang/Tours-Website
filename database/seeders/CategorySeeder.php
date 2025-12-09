<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Angkor Temple Tours',
                'slug' => 'angkor-tours',
                'description' => 'Discover the UNESCO World Heritage Angkor Archaeological Park, home to magnificent Khmer temples including Angkor Wat, Bayon, and Ta Prohm',
                'icon' => 'fa-landmark',
            ],
            [
                'name' => 'Boat & Lake Tours',
                'slug' => 'boat-tours',
                'description' => 'Cruise through Tonle Sap Lake, explore floating villages, and witness the unique lifestyle of water communities',
                'icon' => 'fa-ship',
            ],
            [
                'name' => 'Jungle Adventures',
                'slug' => 'jungle-tours',
                'description' => 'Trek through pristine rainforests, discover exotic wildlife, and explore the breathtaking Cardamom Mountains',
                'icon' => 'fa-tree',
            ],
            [
                'name' => 'Cycling Tours',
                'slug' => 'bicycle-tours',
                'description' => 'Pedal through ancient temples, rice paddies, and traditional villages on eco-friendly bicycle adventures',
                'icon' => 'fa-bicycle',
            ],
            [
                'name' => 'Trekking & Hiking',
                'slug' => 'trekking-tours',
                'description' => 'Hike through mountains, remote villages, and off-the-beaten-path destinations for adventurous travelers',
                'icon' => 'fa-hiking',
            ],
            [
                'name' => 'Private Car Tours',
                'slug' => 'car-tours',
                'description' => 'Travel in comfort with air-conditioned private vehicles and experienced drivers for personalized tours',
                'icon' => 'fa-car',
            ],
            [
                'name' => 'Cultural Experiences',
                'slug' => 'cultural-tours',
                'description' => 'Immerse yourself in Cambodian culture through traditional performances, cooking classes, and village visits',
                'icon' => 'fa-users',
            ],
            [
                'name' => 'Food & Culinary Tours',
                'slug' => 'food-tours',
                'description' => 'Taste authentic Khmer cuisine, explore local markets, and learn traditional cooking techniques',
                'icon' => 'fa-utensils',
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
