<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::first();

        // If no user exists, create one.
        if (!$user) {
            $user = User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }
        
        $events = [
            [
                'name' => 'Summer Wedding Celebration',
                'type' => 'wedding',
                'status' => 'active',
                'date' => now()->addMonths(2)->format('Y-m-d'),
                'start_time' => '16:00:00',
                'end_time' => '23:00:00',
                'location' => 'Grand Plaza Hotel',
                'description' => 'A beautiful summer wedding celebration with family and friends.',
                'expected_guests' => 150,
                'venue_address' => '123 Main Street',
                'venue_city' => 'New York',
                'venue_state' => 'NY',
                'venue_country' => 'USA',
                'venue_zip_code' => '10001',
            ],
            [
                'name' => 'Annual Corporate Conference',
                'type' => 'corporate',
                'status' => 'draft',
                'date' => now()->addMonths(1)->format('Y-m-d'),
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
                'location' => 'Business Center',
                'description' => 'Annual corporate conference with keynote speakers and networking opportunities.',
                'expected_guests' => 200,
                'venue_address' => '456 Business Ave',
                'venue_city' => 'San Francisco',
                'venue_state' => 'CA',
                'venue_country' => 'USA',
                'venue_zip_code' => '94102',
            ],
            [
                'name' => 'Birthday Party for Sarah',
                'type' => 'birthday',
                'status' => 'active',
                'date' => now()->addWeeks(2)->format('Y-m-d'),
                'start_time' => '18:00:00',
                'end_time' => '22:00:00',
                'location' => 'Local Restaurant',
                'description' => 'Celebrating Sarah\'s 30th birthday with close friends and family.',
                'expected_guests' => 25,
                'venue_address' => '789 Party Lane',
                'venue_city' => 'Los Angeles',
                'venue_state' => 'CA',
                'venue_country' => 'USA',
                'venue_zip_code' => '90210',
            ],
            [
                'name' => '10th Anniversary Celebration',
                'type' => 'anniversary',
                'status' => 'completed',
                'date' => now()->subWeeks(1)->format('Y-m-d'),
                'start_time' => '19:00:00',
                'end_time' => '23:00:00',
                'location' => 'Elegant Banquet Hall',
                'description' => 'Celebrating 10 wonderful years of marriage with a romantic dinner.',
                'expected_guests' => 50,
                'venue_address' => '321 Anniversary Blvd',
                'venue_city' => 'Chicago',
                'venue_state' => 'IL',
                'venue_country' => 'USA',
                'venue_zip_code' => '60601',
            ],
            [
                'name' => 'Graduation Ceremony 2024',
                'type' => 'graduation',
                'status' => 'active',
                'date' => now()->addMonths(3)->format('Y-m-d'),
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'location' => 'University Auditorium',
                'description' => 'Graduation ceremony for the class of 2024.',
                'expected_guests' => 300,
                'venue_address' => '555 University Drive',
                'venue_city' => 'Boston',
                'venue_state' => 'MA',
                'venue_country' => 'USA',
                'venue_zip_code' => '02108',
            ],
        ];

        foreach ($events as $eventData) {
            Event::create(array_merge($eventData, ['user_id' => $user->id]));
        }

        $this->command->info('Sample events created successfully!');
    }
}
