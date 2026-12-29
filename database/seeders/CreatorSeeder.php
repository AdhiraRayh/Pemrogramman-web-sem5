<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class CreatorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::firstOrNew([
            'email' => 'creator@example.com'
        ]);

        $user->name = 'Creator';
        $user->password = 'password123';
        $user->role = 'creator';
        $user->save();
    }
}
