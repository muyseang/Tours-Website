<?php

namespace Database\Seeders;

use App\Models\Guide;
use Illuminate\Database\Seeder;

class GuideSeeder extends Seeder
{
    public function run(): void
    {
        $guides = [
            [
                'name' => 'Sokha Rattana',
                'email' => 'sokha.rattana@cambodiatours.com',
                'phone' => '+855 12 345 678',
                'bio' => 'Licensed professional guide with 15+ years of experience specializing in Angkor Archaeological Park and Khmer history. Passionate about sharing Cambodia\'s rich cultural heritage with visitors from around the world.',
                'languages' => ['English', 'French', 'Mandarin'],
                'is_certified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Pheakdey Chan',
                'email' => 'pheakdey.chan@cambodiatours.com',
                'phone' => '+855 12 456 789',
                'bio' => 'Expert eco-tour guide specializing in jungle treks, wildlife spotting, and nature adventures. Former park ranger with deep knowledge of Cambodia\'s biodiversity and conservation efforts.',
                'languages' => ['English', 'German', 'Spanish'],
                'is_certified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Sothea Vann',
                'email' => 'sothea.vann@cambodiatours.com',
                'phone' => '+855 12 567 890',
                'bio' => 'Certified cultural guide with expertise in traditional Cambodian customs, floating villages, and local communities. Skilled photographer who captures memorable moments for guests.',
                'languages' => ['English', 'Japanese', 'Korean'],
                'is_certified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Dara Nith',
                'email' => 'dara.nith@cambodiatours.com',
                'phone' => '+855 12 678 901',
                'bio' => 'Professional cycling tour guide with 10 years of experience. Specializes in countryside tours, community-based tourism, and sustainable travel. Certified bike mechanic.',
                'languages' => ['English', 'Dutch', 'Thai'],
                'is_certified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Sreymom Kosal',
                'email' => 'sreymom.kosal@cambodiatours.com',
                'phone' => '+855 12 789 012',
                'bio' => 'Culinary expert and food tour specialist. Former chef who now shares the secrets of Khmer cuisine. Offers market tours, cooking classes, and authentic dining experiences.',
                'languages' => ['English', 'French', 'Italian'],
                'is_certified' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Virak Bunroeun',
                'email' => 'virak.bunroeun@cambodiatours.com',
                'phone' => '+855 12 890 123',
                'bio' => 'Senior guide with 20+ years of experience. Master storyteller who brings ancient history to life. Specializes in private VIP tours and archaeological site interpretation.',
                'languages' => ['English', 'Portuguese', 'Russian'],
                'is_certified' => true,
                'is_active' => true,
            ],
        ];

        foreach ($guides as $guide) {
            Guide::create($guide);
        }
    }
}
