<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CampaignSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $layouts = [
        ['name' => 'Bunga Pink', 'image_path' => 'frames/frame1.png'],
        ['name' => 'Biru Sobek', 'image_path' => 'frames/frame2.png'],
        ['name' => 'Academic Achievers', 'image_path' => 'frames/frame3.png'],
        ['name' => 'Summer Vibes', 'image_path' => 'frames/frame4.png'],
    ];

    foreach ($layouts as $layout) {
        \App\Models\Campaign::create([
            'name' => $layout['name'],
            'image_path' => $layout['image_path'], // Path relatif dari folder storage
            'status' => true
        ]);
    }
}
}
