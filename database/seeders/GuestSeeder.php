<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Event;
use App\Models\Guest;
use Faker\Factory as Faker;
use Illuminate\Support\Str;

class GuestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = Event::all();
        $faker = Faker::create();

        if ($events->isEmpty()) {
            $this->command->error('No events found. Please run the EventSeeder first.');
            return;
        }

        foreach ($events as $event) {
            for ($i = 0; $i < 20; $i++) {
                $event->guests()->create([
                    'name' => $faker->name,
                    'email' => $faker->unique()->safeEmail,
                    'phone' => $faker->phoneNumber,
                    'card_number' => 'CARD' . strtoupper(Str::random(10)),
                    'invite_type' => $faker->randomElement(['single', 'double']),
                    'platform' => $faker->randomElement(['whatsapp', 'email', 'sms']),
                    'rsvp_status' => $faker->randomElement(['pending', 'confirmed', 'declined', 'maybe']),
                    'attendance_status' => $faker->randomElement(['not_attended', 'attended', 'late']),
                    'notes' => $faker->sentence,
                ]);
            }
        }

        $this->command->info('Sample guests created successfully for all events!');
    }
}
