<?php

namespace Database\Seeders;

use App\Models\Tour;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TourSeeder extends Seeder
{
    public function run(): void
    {
        $angkorCategory = Category::where('slug', 'angkor-tours')->first();
        $boatCategory = Category::where('slug', 'boat-tours')->first();
        $jungleCategory = Category::where('slug', 'jungle-tours')->first();
        $bicycleCategory = Category::where('slug', 'bicycle-tours')->first();
        $carCategory = Category::where('slug', 'car-tours')->first();
        $culturalCategory = Category::where('slug', 'cultural-tours')->first();
        $foodCategory = Category::where('slug', 'food-tours')->first();

        $tours = [
            [
                'category_id' => $angkorCategory->id,
                'title' => 'Angkor Wat Sunrise & Grand Circuit Full Day Tour',
                'slug' => 'angkor-wat-sunrise-grand-circuit',
                'description' => 'Experience the magical sunrise at Angkor Wat followed by an exploration of the Grand Circuit temples. Visit Angkor Thom, Bayon Temple with its 216 smiling faces, Ta Prohm (Tomb Raider temple), and the lesser-known but stunning temples of Pre Rup and Neak Pean. Professional guide and comfortable transportation included.',
                'itinerary' => "4:30 AM - Hotel pickup for sunrise at Angkor Wat\n7:00 AM - Breakfast break at local restaurant\n8:30 AM - Explore Angkor Thom and Bayon Temple\n10:30 AM - Visit Ta Prohm jungle temple\n12:00 PM - Lunch at traditional Khmer restaurant\n1:30 PM - Discover Preah Khan temple\n3:00 PM - Visit Neak Pean water temple\n4:30 PM - Sunset at Pre Rup temple\n6:00 PM - Return to hotel",
                'price' => 149.00,
                'duration_days' => 1,
                'max_participants' => 8,
                'difficulty_level' => 'easy',
                'included_items' => ['Licensed English-speaking guide', 'Hotel pickup and drop-off', 'Air-conditioned vehicle', 'Cold water and towels', 'Entrance fees to all temples'],
                'excluded_items' => ['Breakfast, lunch and drinks', 'Personal expenses', 'Gratuities (optional but appreciated)'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $angkorCategory->id,
                'title' => 'Angkor Temples Discovery 2-Day Private Tour',
                'slug' => 'angkor-temples-2-day-discovery',
                'description' => 'Comprehensive two-day exploration of Angkor Archaeological Park. Visit major temples at a relaxed pace, learn about Khmer architecture and history, explore hidden gems, and experience authentic village life. Perfect for photography enthusiasts and history lovers.',
                'itinerary' => "Day 1: Sunrise at Angkor Wat, Angkor Thom, Bayon Temple, Ta Prohm, Banteay Kdei, sunset at Phnom Bakheng\n\nDay 2: Banteay Srei pink sandstone temple, Landmine Museum, Preah Khan, Neak Pean, Ta Som, East Mebon, Pre Rup",
                'price' => 315.00,
                'duration_days' => 2,
                'max_participants' => 6,
                'difficulty_level' => 'moderate',
                'included_items' => ['Expert licensed guide', 'Private air-conditioned vehicle', 'Cold water and towels', 'Temple pass for 2 days', 'Hotel pickup/drop-off both days'],
                'excluded_items' => ['Meals and beverages', 'Accommodation', 'Personal expenses', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $angkorCategory->id,
                'title' => 'Angkor Wat Small Circuit Half-Day Tour',
                'slug' => 'angkor-wat-small-circuit-half-day',
                'description' => 'Perfect for travelers with limited time. Explore the highlights of Angkor Archaeological Park including Angkor Wat, Bayon Temple, and Ta Prohm in just half a day.',
                'itinerary' => "8:00 AM - Hotel pickup\n8:30 AM - Visit Angkor Wat\n10:30 AM - Explore Bayon Temple\n11:30 AM - Ta Prohm temple\n1:00 PM - Return to hotel",
                'price' => 89.00,
                'duration_days' => 1,
                'max_participants' => 10,
                'difficulty_level' => 'easy',
                'included_items' => ['English-speaking guide', 'Transportation', 'Cold water', 'Temple entrance fee'],
                'excluded_items' => ['Lunch', 'Personal expenses'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => false,
                'is_active' => true,
            ],

            [
                'category_id' => $bicycleCategory->id,
                'title' => 'Angkor Wat Bicycle Adventure Tour',
                'slug' => 'angkor-wat-bicycle-adventure',
                'description' => 'Eco-friendly cycling tour through Angkor Archaeological Park. Ride quality Trek or Giant bicycles along scenic paths, explore temples at your own pace, and visit local villages. Perfect combination of culture, exercise, and adventure. Support vehicle and mechanic included.',
                'itinerary' => "6:30 AM - Hotel pickup and bike fitting\n7:00 AM - Sunrise cycling to Angkor Wat\n9:00 AM - Visit Angkor Thom on bike\n11:00 AM - Cycle through rice paddies\n12:00 PM - Lunch at local countryside restaurant\n1:30 PM - Visit traditional village\n3:00 PM - Explore Ta Prohm temple\n4:30 PM - Cycle back with sunset views\n5:30 PM - Return to hotel",
                'price' => 109.00,
                'duration_days' => 1,
                'max_participants' => 10,
                'difficulty_level' => 'moderate',
                'included_items' => ['Quality Trek or Giant bicycle', 'Helmet and safety gear', 'Certified guide', 'Mechanic support', 'Support vehicle', 'Water and snacks', 'Temple entrance fees'],
                'excluded_items' => ['Lunch', 'Personal expenses', 'Travel insurance'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $bicycleCategory->id,
                'title' => 'Countryside Cycling & Village Life Experience',
                'slug' => 'countryside-cycling-village-experience',
                'description' => 'Escape the tourist crowds and cycle through rural Cambodia. Visit traditional villages, rice paddies, silk farms, and local schools. Meet friendly locals and experience authentic Cambodian countryside life.',
                'itinerary' => "8:00 AM - Hotel pickup\n8:30 AM - Start cycling through countryside\n10:00 AM - Visit local village and silk farm\n11:00 AM - Meet local families\n12:00 PM - Traditional lunch at village home\n1:30 PM - Continue cycling through rice paddies\n3:00 PM - Visit local school\n4:00 PM - Return to Siem Reap",
                'price' => 79.00,
                'duration_days' => 1,
                'max_participants' => 12,
                'difficulty_level' => 'easy',
                'included_items' => ['Quality bicycle', 'Guide', 'Traditional lunch', 'Water', 'Support vehicle'],
                'excluded_items' => ['Donations to school (optional)', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => false,
                'is_active' => true,
            ],

            [
                'category_id' => $boatCategory->id,
                'title' => 'Tonle Sap Lake Floating Village & Mangroves Tour',
                'slug' => 'tonle-sap-floating-village-tour',
                'description' => 'Discover the fascinating floating villages of Tonle Sap Lake, Southeast Asia\'s largest freshwater lake. Cruise through stilted houses, floating schools, and churches. Explore mangrove forests and learn about the unique ecosystem. Witness the daily life of fishing communities.',
                'itinerary' => "8:00 AM - Hotel pickup\n9:00 AM - Arrive at Tonle Sap Lake\n9:30 AM - Board private motorboat\n10:00 AM - Visit Kampong Phluk floating village\n11:30 AM - Explore mangrove forest by canoe\n12:30 PM - Lunch at floating restaurant\n2:00 PM - Continue lake exploration\n3:30 PM - Visit fish farm and crocodile farm\n4:30 PM - Return to shore\n5:30 PM - Hotel drop-off",
                'price' => 129.00,
                'duration_days' => 1,
                'max_participants' => 12,
                'difficulty_level' => 'easy',
                'included_items' => ['Private motorboat', 'Licensed guide', 'Life jackets', 'Canoe for mangrove forest', 'Water and snacks', 'Hotel transfers'],
                'excluded_items' => ['Lunch at floating restaurant', 'Drinks', 'Donations to village', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $boatCategory->id,
                'title' => 'Sunset Cruise on Tonle Sap Lake',
                'slug' => 'tonle-sap-sunset-cruise',
                'description' => 'Romantic sunset boat cruise on Tonle Sap Lake. Enjoy stunning views, observe local fishing activities, and watch the sun set over the water. Includes drinks and snacks.',
                'itinerary' => "4:00 PM - Hotel pickup\n4:30 PM - Board boat\n5:00 PM - Cruise and observe fishing activities\n6:00 PM - Sunset viewing with drinks\n6:45 PM - Return to shore\n7:15 PM - Hotel drop-off",
                'price' => 69.00,
                'duration_days' => 1,
                'max_participants' => 15,
                'difficulty_level' => 'easy',
                'included_items' => ['Boat cruise', 'Guide', 'Drinks and snacks', 'Life jackets', 'Hotel transfers'],
                'excluded_items' => ['Dinner', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => false,
                'is_active' => true,
            ],

            [
                'category_id' => $jungleCategory->id,
                'title' => 'Cardamom Mountains Jungle Expedition (4D/3N)',
                'slug' => 'cardamom-mountains-4d3n',
                'description' => 'Ultimate jungle adventure into Cambodia\'s pristine Cardamom Mountains rainforest. Trek through dense jungle, spot exotic wildlife including gibbons and hornbills, swim in pristine waterfalls, kayak jungle rivers, and camp under the stars. For adventurous travelers seeking authentic wilderness experience.',
                'itinerary' => "Day 1: Depart Siem Reap early morning, 6-hour drive to Cardamom Mountains, jungle orientation, setup camp, evening wildlife spotting walk\n\nDay 2: Full day jungle trekking, wildlife observation, swim at hidden waterfalls, learn jungle survival skills, overnight camping\n\nDay 3: Morning river kayaking, visit indigenous village, learn about forest conservation, night safari to spot nocturnal animals\n\nDay 4: Early morning bird watching, pack up camp, trek back to base, return journey to Siem Reap (arrive evening)",
                'price' => 1050.00,
                'duration_days' => 4,
                'max_participants' => 6,
                'difficulty_level' => 'challenging',
                'included_items' => ['Expert jungle guide', 'All camping equipment and tents', 'All meals (breakfast, lunch, dinner)', 'Round-trip transportation from Siem Reap', 'Kayaking equipment', 'First aid kit', 'Park entrance fees'],
                'excluded_items' => ['Travel insurance (required)', 'Personal trekking gear', 'Gratuities', 'Alcoholic beverages'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => true,
                'is_active' => true,
            ],
            [
                'category_id' => $jungleCategory->id,
                'title' => 'Cardamom Mountains Adventure (3D/2N)',
                'slug' => 'cardamom-mountains-3d2n',
                'description' => 'Three-day jungle adventure for nature lovers. Trek through rainforest, discover waterfalls, observe wildlife, and camp in the wilderness. Perfect introduction to jungle trekking.',
                'itinerary' => "Day 1: Travel to Cardamom Mountains, setup camp, evening wildlife walk\n\nDay 2: Full day jungle trekking, waterfall swimming, bird watching\n\nDay 3: Morning exploration, pack camp, return to Siem Reap",
                'price' => 875.00,
                'duration_days' => 3,
                'max_participants' => 6,
                'difficulty_level' => 'challenging',
                'included_items' => ['Expert guide', 'Camping gear', 'All meals', 'Transportation', 'Park fees'],
                'excluded_items' => ['Travel insurance', 'Personal items', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => false,
                'is_active' => true,
            ],

            [
                'category_id' => $culturalCategory->id,
                'title' => 'Cambodian Culture & Traditional Arts Day Tour',
                'slug' => 'cambodian-culture-traditional-arts',
                'description' => 'Immerse yourself in Cambodian culture. Visit Artisans Angkor to see traditional crafts, watch Apsara dance performance, explore local markets, and learn about Khmer traditions and customs.',
                'itinerary' => "8:00 AM - Hotel pickup\n8:30 AM - Visit Artisans Angkor workshop\n10:00 AM - Traditional silk weaving demonstration\n11:00 AM - Local market tour\n12:00 PM - Traditional Khmer lunch\n2:00 PM - Visit National Museum\n4:00 PM - Apsara dance performance\n6:00 PM - Return to hotel",
                'price' => 95.00,
                'duration_days' => 1,
                'max_participants' => 10,
                'difficulty_level' => 'easy',
                'included_items' => ['Guide', 'Transportation', 'Entrance fees', 'Dance show tickets', 'Water'],
                'excluded_items' => ['Lunch', 'Personal purchases', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => false,
                'is_active' => true,
            ],

            [
                'category_id' => $foodCategory->id,
                'title' => 'Siem Reap Food Tour & Cooking Class',
                'slug' => 'siem-reap-food-tour-cooking-class',
                'description' => 'Culinary adventure through Siem Reap. Visit bustling local markets, taste street food favorites, and learn to cook authentic Khmer dishes. Hands-on cooking class with professional chef.',
                'itinerary' => "8:00 AM - Meet at local market\n8:30 AM - Market tour and ingredient shopping\n10:00 AM - Traditional breakfast tasting\n11:00 AM - Cooking class begins\n1:00 PM - Enjoy your cooked lunch\n2:30 PM - Street food tour\n4:00 PM - End at hotel",
                'price' => 79.00,
                'duration_days' => 1,
                'max_participants' => 8,
                'difficulty_level' => 'easy',
                'included_items' => ['Expert food guide/chef', 'Market tour', 'Cooking class', 'All food tastings', 'Recipe book', 'Transportation'],
                'excluded_items' => ['Additional drinks', 'Tips'],
                'meeting_point' => 'Old Market area, Siem Reap',
                'is_featured' => true,
                'is_active' => true,
            ],

            [
                'category_id' => $carCategory->id,
                'title' => 'Banteay Srei & Grand Circuit Private Car Tour',
                'slug' => 'banteay-srei-grand-circuit-car-tour',
                'description' => 'Comfortable air-conditioned car tour to distant temples. Visit the exquisite pink sandstone Banteay Srei temple, explore the Grand Circuit temples, and enjoy a relaxed day with private driver.',
                'itinerary' => "8:00 AM - Hotel pickup\n9:00 AM - Visit Banteay Srei\n11:00 AM - Explore Banteay Samre\n12:00 PM - Lunch break\n1:30 PM - Visit Preah Khan\n3:00 PM - Neak Pean and Ta Som\n4:30 PM - Return to hotel",
                'price' => 125.00,
                'duration_days' => 1,
                'max_participants' => 4,
                'difficulty_level' => 'easy',
                'included_items' => ['Private car with A/C', 'English-speaking driver', 'Cold water', 'Entrance fees', 'Hotel pickup/drop-off'],
                'excluded_items' => ['Lunch', 'Guide (optional add-on)', 'Tips'],
                'meeting_point' => 'Hotel lobby in Siem Reap',
                'is_featured' => false,
                'is_active' => true,
            ],
        ];

        foreach ($tours as $tour) {
            Tour::create($tour);
        }
    }
}
