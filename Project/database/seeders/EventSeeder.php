<?php
// filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\database\seeders\EventSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $events = [
            // 5 published/test events
            [
                'name' => 'Test Event 1',
                'location' => 'Antwerp',
                'event_date' => '2026-06-10',
                'type' => 'Test',
                'profit_loss' => 120.50,
                'idea_from' => 'Admin',
                'status' => 'Published',
            ],
            [
                'name' => 'Test Event 2',
                'location' => 'Brussels',
                'event_date' => '2026-06-12',
                'type' => 'Test',
                'profit_loss' => -35.00,
                'idea_from' => 'Admin',
                'status' => 'Published',
            ],
            [
                'name' => 'Test Event 3',
                'location' => 'Ghent',
                'event_date' => '2026-06-14',
                'type' => 'Demo',
                'profit_loss' => 0.00,
                'idea_from' => 'Team',
                'status' => 'Published',
            ],
            [
                'name' => 'Test Event 4',
                'location' => 'Leuven',
                'event_date' => '2026-06-16',
                'type' => 'Test',
                'profit_loss' => 250.00,
                'idea_from' => 'Marketing',
                'status' => 'Published',
            ],
            [
                'name' => 'Test Event 5',
                'location' => 'Bruges',
                'event_date' => '2026-06-18',
                'type' => 'Demo',
                'profit_loss' => 75.25,
                'idea_from' => 'Support',
                'status' => 'Published',
            ],

            // 5 draft events
            [
                'name' => 'Draft Event 1',
                'location' => 'Mechelen',
                'event_date' => '2026-07-01',
                'type' => 'Draft',
                'profit_loss' => 0.00,
                'idea_from' => 'Draft',
                'status' => 'Draft',
            ],
            [
                'name' => 'Draft Event 2',
                'location' => 'Hasselt',
                'event_date' => '2026-07-03',
                'type' => 'Draft',
                'profit_loss' => 0.00,
                'idea_from' => 'Draft',
                'status' => 'Draft',
            ],
            [
                'name' => 'Draft Event 3',
                'location' => 'Kortrijk',
                'event_date' => '2026-07-05',
                'type' => 'Draft',
                'profit_loss' => 0.00,
                'idea_from' => 'Draft',
                'status' => 'Draft',
            ],
            [
                'name' => 'Draft Event 4',
                'location' => 'Ostend',
                'event_date' => '2026-07-07',
                'type' => 'Draft',
                'profit_loss' => 0.00,
                'idea_from' => 'Draft',
                'status' => 'Draft',
            ],
            [
                'name' => 'Draft Event 5',
                'location' => 'Namur',
                'event_date' => '2026-07-09',
                'type' => 'Draft',
                'profit_loss' => 0.00,
                'idea_from' => 'Draft',
                'status' => 'Draft',
            ],
        ];

        foreach ($events as $event) {
            DB::table('events')->insert([
                ...$event,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}