<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('site_settings')->insert([
            [
                'key' => 'tours_banner_title',
                'value' => 'Explore Our Tours',
                'type' => 'text',
                'group' => 'tours',
                'description' => 'Tours Page Banner Title',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'tours_banner_subtitle',
                'value' => 'Find your perfect adventure from our collection of amazing tours',
                'type' => 'textarea',
                'group' => 'tours',
                'description' => 'Tours Page Banner Subtitle',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'tours_banner_image',
                'value' => '',
                'type' => 'image',
                'group' => 'tours',
                'description' => 'Tours Page Banner Background Image',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('site_settings')
            ->whereIn('key', ['tours_banner_title', 'tours_banner_subtitle', 'tours_banner_image'])
            ->delete();
    }
};
