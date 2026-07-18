<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $hotels = Hotel::all();
        $roomTypes = RoomType::all();

        foreach ($hotels as $hotel) {
            foreach ($roomTypes as $index => $roomType) {
                for ($i = 1; $i <= 5; $i++) {
                    Room::create([
                        'tenant_id' => $hotel->tenant_id,
                        'hotel_id' => $hotel->id,
                        'room_type_id' => $roomType->id,
                        'room_number' => $roomType->id . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                        'floor' => rand(1, 5) . 'rd',
                        'is_available' => rand(0, 1) ? true : false,
                        'is_clean' => true,
                        'notes' => null
                    ]);
                }
            }
        }

        Room::factory(50)->create();
    }
}