<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
   
    public function run(): void
    {
       
        DB::table('roles')->insertOrIgnore([
            ['name' => 'SuperAdmin'],
            ['name' => 'Admin'],
            ['name' => 'Member'],
            ['name' => 'Sales'],
            ['name' => 'Manager'],
        ]);

        
        DB::unprepared("
            INSERT IGNORE INTO users (id, name, email, password, created_at)
            VALUES (
                1,
                'Super Admin',
                'superadmin@example.com',
                '".Hash::make('password')."',
                NOW()
            )
        ");

        
        DB::unprepared("
            INSERT IGNORE INTO role_user (user_id, role_id)
            VALUES (
                1,
                (SELECT id FROM roles WHERE name = 'SuperAdmin')
            )
        ");
    }
}
