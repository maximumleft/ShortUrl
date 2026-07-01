<?php

namespace Database\Seeders;

use App\Models\Link;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['email' => 'demo@example.com'],
            [
                'name' => 'Demo',
                'password' => Hash::make('password'),
            ]
        );

        $link = Link::firstOrCreate(
            ['user_id' => $user->id, 'original_url' => 'https://laravel.com/docs'],
        );

        if ($link->clicks()->doesntExist()) {
            $link->clicks()->createMany([
                ['ip_address' => '127.0.0.1', 'user_agent' => 'Mozilla/5.0'],
                ['ip_address' => '10.0.0.5', 'user_agent' => 'curl/8.0'],
            ]);
        }
    }
}
