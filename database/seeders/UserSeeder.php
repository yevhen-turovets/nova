<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Seller;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        //
        User::firstOrCreate(
            ['email' => 'seller@example.com'], // Check if a user with this email already exists
            [
                'name' => 'Seller',
                'password' => Hash::make('password'),
                'is_admin' => false,
            ]
        );
        $role = Role::firstOrCreate(
            ['name' => 'seller']
        );

        $user = \App\Models\User::where('email', 'seller@example.com')->first(); // Change this to your email.
        if ($user) {
            $user->assignRole('seller');
            $seller = Seller::firstOrCreate([
                'id' => 1,
                'user_id' => $user->id,
                'first_name' => 'John',
                'last_name' => 'Brown',
                'country_id' => 1,
                'store_name' => 'store_name',
                'email' => 'seller@example.com',
                'discord_username' => 'seller',
                'telegram_username' => 'seller',
                'owns_team' => true,
                'team_name' => 'seller',
            ]);
            return "roles has been created";
        } else {
            return 'User not found';
        }

    }
}
