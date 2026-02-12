<?php

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\User::create([
            'name' => 'Aldmic',
            'username' => 'aldmic',
            'email' => 'aldmic@example.com',
            'password' => bcrypt('123abc123'),
        ]);
    }
}
