<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Ahmed',
        //     'email' => 'test@gmail.com',
        //     "password"=>"123456"
        // ]);
        User::create([
            "name"=> "alami", 

 "email"=> "alami@gmail.com", 

 "password"=> Hash::make("alami")
        ]);
    }
}
