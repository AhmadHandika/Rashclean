<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MembershipLevel;

class MembershipLevelSeeder extends Seeder
{
    public function run(): void
    {
        MembershipLevel::insert([
            ['name' => 'Bronze',   'min_points' => 1,   'max_points' => 9,    'discount_percent' => 5,  'badge_color' => '#cd7f32'],
            ['name' => 'Silver',   'min_points' => 10,  'max_points' => 29,   'discount_percent' => 10, 'badge_color' => '#c0c0c0'],
            ['name' => 'Gold',     'min_points' => 30,  'max_points' => 59,   'discount_percent' => 15, 'badge_color' => '#ffd700'],
            ['name' => 'Platinum', 'min_points' => 60,  'max_points' => 99,   'discount_percent' => 20, 'badge_color' => '#e5e4e2'],
            ['name' => 'Diamond',  'min_points' => 100, 'max_points' => null, 'discount_percent' => 25, 'badge_color' => '#b9f2ff'],
        ]);
    }
}