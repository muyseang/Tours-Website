<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            [
                'key' => 'banner_1_title',
                'value' => 'Discover Amazing Adventures',
                'type' => 'text',
                'group' => 'banner',
                'description' => 'First banner title on homepage',
            ],
            [
                'key' => 'banner_1_subtitle',
                'value' => 'Experience unforgettable tours with our licensed professional guides',
                'type' => 'textarea',
                'group' => 'banner',
                'description' => 'First banner subtitle on homepage',
            ],
            [
                'key' => 'banner_1_image',
                'value' => null,
                'type' => 'image',
                'group' => 'banner',
                'description' => 'First banner background image',
            ],
            [
                'key' => 'banner_2_title',
                'value' => 'Licensed Expert Guides',
                'type' => 'text',
                'group' => 'banner',
                'description' => 'Second banner title on homepage',
            ],
            [
                'key' => 'banner_2_subtitle',
                'value' => 'Travel with certified guides who know every hidden gem',
                'type' => 'textarea',
                'group' => 'banner',
                'description' => 'Second banner subtitle on homepage',
            ],
            [
                'key' => 'banner_2_image',
                'value' => null,
                'type' => 'image',
                'group' => 'banner',
                'description' => 'Second banner background image',
            ],
            [
                'key' => 'banner_3_title',
                'value' => 'Best Price Guarantee',
                'type' => 'text',
                'group' => 'banner',
                'description' => 'Third banner title on homepage',
            ],
            [
                'key' => 'banner_3_subtitle',
                'value' => 'Premium quality tours at unbeatable prices',
                'type' => 'textarea',
                'group' => 'banner',
                'description' => 'Third banner subtitle on homepage',
            ],
            [
                'key' => 'banner_3_image',
                'value' => null,
                'type' => 'image',
                'group' => 'banner',
                'description' => 'Third banner background image',
            ],

            [
                'key' => 'site_name',
                'value' => 'Cambodia Tours',
                'type' => 'text',
                'group' => 'content',
                'description' => 'Website name',
            ],
            [
                'key' => 'site_tagline',
                'value' => 'Experience Amazing Tours with Licensed Guides',
                'type' => 'text',
                'group' => 'content',
                'description' => 'Website tagline/slogan',
            ],
            [
                'key' => 'about_title',
                'value' => 'About Our Tours',
                'type' => 'text',
                'group' => 'content',
                'description' => 'About section title',
            ],
            [
                'key' => 'about_description',
                'value' => 'We offer amazing tours in Cambodia with professional licensed guides. Discover the beauty and rich culture of Southeast Asia with our expert team. From ancient temples to pristine jungles, we provide unforgettable experiences tailored to your interests.',
                'type' => 'textarea',
                'group' => 'content',
                'description' => 'About section description',
            ],
            [
                'key' => 'contact_email',
                'value' => 'info@cambodiatours.com',
                'type' => 'text',
                'group' => 'content',
                'description' => 'Contact email address',
            ],
            [
                'key' => 'contact_phone',
                'value' => '+855 12 345 678',
                'type' => 'text',
                'group' => 'content',
                'description' => 'Contact phone number',
            ],
            [
                'key' => 'contact_address',
                'value' => 'Siem Reap, Cambodia',
                'type' => 'text',
                'group' => 'content',
                'description' => 'Contact address',
            ],
        ];

        foreach ($settings as $setting) {
            SiteSetting::updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
