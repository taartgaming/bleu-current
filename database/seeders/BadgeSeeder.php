<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    public function run(): void
    {
        $badges = [
            [
                'slug' => 'first-drop',
                'name' => 'First Drop',
                'description' => 'Made your very first donation.',
                'badge_picture' => 'images/badges/first-drop.svg',
                'rule_type' => 'donation_count',
                'target_value' => 1,
            ],
            [
                'slug' => 'shoreline-supporter',
                'name' => 'Shoreline Supporter',
                'description' => 'Contributed €25 or more in a single donation.',
                'badge_picture' => 'images/badges/shoreline-supporter.svg',
                'rule_type' => 'single_donation',
                'target_value' => 25,
            ],
            [
                'slug' => 'steady-current',
                'name' => 'Steady Current',
                'description' => 'Started a recurring donation subscription.',
                'badge_picture' => 'images/badges/steady-current.svg',
                'rule_type' => 'has_subscription',
                'target_value' => 1,
            ],
            [
                'slug' => 'river-guardian',
                'name' => 'River Guardian',
                'description' => 'Contributed €75 or more in a single donation.',
                'badge_picture' => 'images/badges/river-guardian.svg',
                'rule_type' => 'single_donation',
                'target_value' => 75,
            ],
            [
                'slug' => '100kg-club',
                'name' => '100kg Club',
                'description' => 'Reached €100 in total lifetime donations.',
                'badge_picture' => 'images/badges/100kg-club.svg',
                'rule_type' => 'total_donated',
                'target_value' => 100,
            ],
            [
                'slug' => 'research-pioneer',
                'name' => 'Research Pioneer',
                'description' => 'Reached €250 in total lifetime donations.',
                'badge_picture' => 'images/badges/research-pioneer.svg',
                'rule_type' => 'total_donated',
                'target_value' => 250,
            ],
            [
                'slug' => 'ocean-champion',
                'name' => 'Ocean Champion',
                'description' => 'Reached €500 in total lifetime donations.',
                'badge_picture' => 'images/badges/ocean-champion.svg',
                'rule_type' => 'total_donated',
                'target_value' => 500,
            ],
            [
                'slug' => 'official-partner',
                'name' => 'Official Partner',
                'description' => 'Registered as an official Bleu Current partner organization.',
                'badge_picture' => 'images/badges/official-partner.svg',
                'rule_type' => 'is_partner',
                'target_value' => 1,
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
