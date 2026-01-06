<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Room::insert([
            [
                'name' => 'Kamar Deluxe Ocean',
                'description' => 'Kamar luas dengan pemandangan laut, AC, WiFi, dan sarapan gratis.',
                'price' => 500000,
                'image' => 'deluxe.jpg',
                'is_available' => true,
                'created_at' => now(),
            ],
            [
                'name' => 'Kamar Standard Garden',
                'description' => 'Kamar nyaman dengan pemandangan taman, cocok untuk backpacker.',
                'price' => 300000,
                'image' => 'standard.jpg',
                'is_available' => true,
                'created_at' => now(),
            ],
            [
                'name' => 'Suite Family',
                'description' => 'Kamar besar untuk keluarga, 2 tempat tidur king size dan dapur mini.',
                'price' => 1200000,
                'image' => 'family.jpg',
                'is_available' => true,
                'created_at' => now(),
            ]
        ]);
    }
}
