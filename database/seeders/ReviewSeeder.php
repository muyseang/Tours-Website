<?php

namespace Database\Seeders;

use App\Models\Review;
use App\Models\Tour;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $tours = Tour::all();

        if ($tours->isEmpty()) {
            return;
        }

        $reviews = [
            [
                'tour_id' => $tours->get(0)->id ?? $tours->first()->id,
                'customer_name' => 'Emily Johnson',
                'customer_email' => 'emily.j@gmail.com',
                'rating' => 5,
                'comment' => 'Absolutely spectacular! The sunrise at Angkor Wat was a once-in-a-lifetime experience. Our guide Sokha was incredibly knowledgeable and patient with all our questions. The tour was well-organized and the vehicle was comfortable. Highly recommend!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(0)->id ?? $tours->first()->id,
                'customer_name' => 'David Chen',
                'customer_email' => 'dchen88@gmail.com',
                'rating' => 5,
                'comment' => 'Perfect tour! Got to see all the main temples with plenty of time at each. Guide was excellent - spoke perfect English and knew all the history. Worth every dollar!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(0)->id ?? $tours->first()->id,
                'customer_name' => 'Sophie Martin',
                'customer_email' => 'sophie.martin@outlook.com',
                'rating' => 4,
                'comment' => 'Great experience overall! The temples are stunning and the guide was very professional. Only minor issue was it got quite hot in the afternoon, but that\'s to be expected. Bring lots of water!',
                'is_verified' => true,
                'is_published' => true,
            ],

            [
                'tour_id' => $tours->get(1)->id ?? $tours->first()->id,
                'customer_name' => 'Michael O\'Brien',
                'customer_email' => 'mobrien@yahoo.com',
                'rating' => 5,
                'comment' => 'The two-day tour is the way to go if you want to really appreciate Angkor. We didn\'t feel rushed at all. Our guide Pheakdey was fantastic - took us to some lesser-known temples on day 2 that were amazing. Great photos!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(1)->id ?? $tours->first()->id,
                'customer_name' => 'Lisa Wang',
                'customer_email' => 'lisa.wang@gmail.com',
                'rating' => 5,
                'comment' => 'Best tour we\'ve ever taken! Two days was perfect to explore without feeling exhausted. The guide was knowledgeable, friendly, and took amazing photos for us. Highly recommended!',
                'is_verified' => true,
                'is_published' => true,
            ],

            [
                'tour_id' => $tours->get(3)->id ?? $tours->first()->id,
                'customer_name' => 'James Anderson',
                'customer_email' => 'james.a@hotmail.com',
                'rating' => 5,
                'comment' => 'What an adventure! Cycling through the temples was such a unique experience. The bikes were excellent quality and the support vehicle was always nearby. Guide Dara was wonderful. Best way to see Angkor!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(3)->id ?? $tours->first()->id,
                'customer_name' => 'Rachel Thompson',
                'customer_email' => 'rachel.t92@gmail.com',
                'rating' => 4,
                'comment' => 'Really enjoyed the cycling tour! It\'s more active than a regular tour but so worth it. You see more of the countryside and it feels more eco-friendly. Would recommend for anyone with decent fitness.',
                'is_verified' => true,
                'is_published' => true,
            ],

            [
                'tour_id' => $tours->get(5)->id ?? $tours->first()->id,
                'customer_name' => 'Thomas Mueller',
                'customer_email' => 'tmueller@web.de',
                'rating' => 5,
                'comment' => 'Fascinating glimpse into life on Tonle Sap Lake. The floating villages are incredible - schools, churches, everything on the water. Our guide Sothea explained everything beautifully. A must-do tour!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(5)->id ?? $tours->first()->id,
                'customer_name' => 'Marie Dubois',
                'customer_email' => 'marie.dubois@gmail.com',
                'rating' => 4,
                'comment' => 'Very interesting tour of the floating villages. The boat was comfortable and the guide was informative. Eye-opening to see how people live on the water. Definitely worth doing.',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(5)->id ?? $tours->first()->id,
                'customer_name' => 'Alex Rodriguez',
                'customer_email' => 'a.rodriguez@outlook.com',
                'rating' => 3,
                'comment' => 'Good experience but felt a bit touristy at times. The floating villages are genuine but there\'s definitely a lot of tourism infrastructure. Still glad we did it though.',
                'is_verified' => true,
                'is_published' => true,
            ],

            [
                'tour_id' => $tours->get(7)->id ?? $tours->first()->id,
                'customer_name' => 'Mark Stevens',
                'customer_email' => 'mark.stevens@gmail.com',
                'rating' => 5,
                'comment' => 'Epic adventure! This tour is not for everyone - it\'s physically demanding and you\'re really in the jungle. But if you love nature and adventure, it\'s incredible. Saw gibbons, amazing birds, and waterfalls. Guide was excellent and kept us safe.',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(7)->id ?? $tours->first()->id,
                'customer_name' => 'Jennifer Lee',
                'customer_email' => 'jenn.lee@yahoo.com',
                'rating' => 5,
                'comment' => 'Best adventure of my life! The Cardamom Mountains are pristine and beautiful. Camping under the stars, hearing the jungle at night, seeing wildlife - unforgettable. Be prepared for basic conditions but so worth it!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(7)->id ?? $tours->first()->id,
                'customer_name' => 'Paul Wilson',
                'customer_email' => 'p.wilson@outlook.com',
                'rating' => 4,
                'comment' => 'Amazing jungle experience but definitely challenging. Lots of hiking and basic camping. The wildlife and scenery made it all worthwhile. Make sure you\'re in good shape before booking!',
                'is_verified' => true,
                'is_published' => true,
            ],

            [
                'tour_id' => $tours->get(10)->id ?? $tours->first()->id,
                'customer_name' => 'Anna Bergström',
                'customer_email' => 'anna.b@gmail.com',
                'rating' => 5,
                'comment' => 'Delicious tour! We learned so much about Khmer cuisine. The cooking class was hands-on and fun, and the market tour was fascinating. Chef Sreymom was delightful. Highly recommend for food lovers!',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(10)->id ?? $tours->first()->id,
                'customer_name' => 'Robert Kim',
                'customer_email' => 'rob.kim@gmail.com',
                'rating' => 5,
                'comment' => 'Best food tour ever! Tried so many delicious dishes and learned to cook three traditional recipes. The chef was patient and funny. Great way to experience Cambodian culture through food.',
                'is_verified' => true,
                'is_published' => true,
            ],
            [
                'tour_id' => $tours->get(10)->id ?? $tours->first()->id,
                'customer_name' => 'Sarah Mitchell',
                'customer_email' => 'smitchell@hotmail.com',
                'rating' => 4,
                'comment' => 'Really enjoyed this tour! Market was colorful and interesting, cooking class was fun and informative. Left with a full stomach and new recipes to try at home. Definitely recommended!',
                'is_verified' => true,
                'is_published' => true,
            ],
        ];

        foreach ($reviews as $review) {
            Review::create($review);
        }
    }
}
