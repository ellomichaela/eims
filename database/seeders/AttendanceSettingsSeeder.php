<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class AttendanceSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         DB::table('attendance_settings')->insert([
            'id' => 1,
            'fine_amount' => 25,
            'morning_login_start' => '06:00:00',
            'morning_login_end' => '08:00:00',
            'morning_logout_start' => '11:30:00',
            'morning_logout_end' => '12:00:00',
            'afternoon_login_start' => '12:30:00',
            'afternoon_login_end' => '14:00:00',
            'afternoon_logout_start' => '16:30:00',
            'afternoon_logout_end' => '17:00:00',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }
}
