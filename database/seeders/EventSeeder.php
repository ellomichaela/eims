<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Event;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $events = [
            // Major Games (category_id = 1)
            ['name' => 'BASKETBALL', 'category_id' => 1],
            ['name' => 'VOLLEYBALL', 'category_id' => 1],
            ['name' => 'SOFTBALL', 'category_id' => 1],
            ['name' => 'SOCCER', 'category_id' => 1],

            // Minor Games (category_id = 2)
            ['name' => 'BADMINTOON', 'category_id' => 2],
            ['name' => 'TABLE TENNIS', 'category_id' => 2],
            ['name' => 'PAON-PAON', 'category_id' => 2],
            ['name' => 'PATINTERO', 'category_id' => 2],
            ['name' => 'DODGEBALL', 'category_id' => 2],
            ['name' => 'SLIPPER GAME', 'category_id' => 2],
            ['name' => 'LUKSONG TINIK', 'category_id' => 2],
            
            // Beach Games (category_id = 3)
            ['name' => 'TUG OF WAR', 'category_id' => 3],
            ['name' => 'FRISBEE', 'category_id' => 3],
            ['name' => 'BEACH VOLLEYBALL', 'category_id' => 3],
            ['name' => 'BOAT MAKING', 'category_id' => 3],
            ['name' => 'FUTSAL', 'category_id' => 3],
            ['name' => 'SHOTPUT', 'category_id' => 3],
            ['name' => 'JAVELIN', 'category_id' => 3],
            ['name' => 'SPRINTING', 'category_id' => 3],
            ['name' => 'LONG JUMP', 'category_id' => 3],
            ['name' => 'SAND CASTLE', 'category_id' => 3],


            // Mind Games (category_id = 4)
            ['name' => 'CHESS', 'category_id' => 4],
            ['name' => 'WORD FACTORY', 'category_id' => 4],
            ['name' => 'SCRABBLE', 'category_id' => 4],
            ['name' => 'TETRIZ PUZZLE', 'category_id' => 4],

        ];

        DB::table('events')->insert($events);
    }
}
