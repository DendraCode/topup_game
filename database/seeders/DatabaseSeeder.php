<?php
namespace Database\Seeders;
use App\Models\{User, Game};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin', 'email' => 'admin@topup.test', 'password' => 'admin12345'])
            ->forceFill(['role' => 'admin'])->save();

        foreach (['Mobile Legends' => '86 Diamond', 'Free Fire' => '140 Diamond', 'PUBG Mobile' => '60 UC'] as $game => $item) {
            Game::create(['name' => $game])->products()->create(['name' => $item, 'price' => 20000]);
        }
    }
}