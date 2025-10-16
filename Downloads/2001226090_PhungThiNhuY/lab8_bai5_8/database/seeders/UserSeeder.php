<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $user->profile()->create([
            'address' => '123 Đường ABC, TP.HCM',
            'phone' => '0909123456',
        ]);
    }
}
