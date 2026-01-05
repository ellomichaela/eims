<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Venue;

class VenueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $venues = [
            ['name' => 'Main Basketball Court', 'status' => 1, 'description' => 'Indoor court for basketball events'],
            ['name' => 'Open Field', 'status' => 1, 'description' => 'Outdoor space for soccer and field events'],
            ['name' => 'Beach Area', 'status' => 1, 'description' => 'Venue for beach and sand-based games'],
            ['name' => 'Activity Hall', 'status' => 1, 'description' => 'Indoor venue for mind games and board games'],
            ['name' => 'Volleyball Court', 'status' => 1, 'description' => 'Court for volleyball matches'],
            ['name' => 'Softball Diamond', 'status' => 1, 'description' => 'Field area for softball games'],
        ];

        DB::table('venues')->insert($venues);
    }
}
