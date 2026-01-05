<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create roles
        $role = new Role();
        $role->name = 'President';
        $role->save();

        $role = new Role();
        $role->name = 'Vice-President';
        $role->save();

        $role = new Role();
        $role->name = 'Sport-Executive';
        $role->save();

        $role = new Role();
        $role->name = 'Administrator';
        $role->save();

        $role = new Role();
        $role->name = 'Grievance-Committee';
        $role->save();

        // Create users
        $President = Role::where('name', 'President')->first();
        $vicePresident = Role::where('name', 'Vice-President')->first();
        $sportExecutive = Role::where('name', 'Sport-Executive')->first();
        $grievanceCommittee = Role::where('name', 'Grievance-Committee')->first();
        $administrator = Role::where('name', 'Administrator')->first();

        $user = new User();
        $user->name = 'Athena Klein';
        $user->email = 'actor-1@mailinator.com';
        $user->password = bcrypt('password');
        $user->save();
        $user->roles()->attach($sportExecutive);

        $user = new User();
        $user->name = 'Sean Rasmussen';
        $user->email = 'actor-2@mailinator.com';
        $user->password = bcrypt('password');
        $user->save();
        $user->roles()->attach($vicePresident);

        $user = new User();
        $user->name = 'Erin Careys';
        $user->email = 'actor-3@mailinator.com';
        $user->password = bcrypt('password');
        $user->save();
        $user->roles()->attach($President);

        $user = new User();
        $user->name = 'Lloyd Guia';
        $user->email = 'Grievance-Committee@mailinator.com';
        $user->password = bcrypt('password');
        $user->save();
        $user->roles()->attach($grievanceCommittee);

        $user = new User();
        $user->name = 'Krisha Castillon';
        $user->email = 'Administrator@mailinator.com';
        $user->password = bcrypt('password');
        $user->save();
        $user->roles()->attach($administrator);
    }
}
