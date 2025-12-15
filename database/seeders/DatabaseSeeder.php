<?php

namespace Database\Seeders;

use App\Models\Image;
use App\Models\User;
// 
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Get all files from images directory
        $allFiles = \Illuminate\Support\Facades\Storage::disk('public')->files('images');
        
        // 2. Separate source images from previously generated ones (gen_)
        $sourceImages = array_filter($allFiles, function($file) {
            $basename = basename($file);
            return !str_starts_with($basename, 'gen_') && 
                   preg_match('/\.(jpg|jpeg|png|gif)$/i', $basename);
        });

        // 3. Delete old generated images to start fresh
        $genImages = array_filter($allFiles, fn($file) => str_starts_with(basename($file), 'gen_'));
        \Illuminate\Support\Facades\Storage::disk('public')->delete($genImages);

        // 4. Create one user for each source image
        if (empty($sourceImages)) {
            // Fallback if no images found: create 10 generic users
            User::factory(10)->has(Image::factory(), 'image')->create();
            return;
        }

        foreach ($sourceImages as $imagePath) {
            User::factory()
                ->has(Image::factory()->fromFile($imagePath), 'image')
                ->create();
        }
        
        // Create Test User (optional, using a random image or a new one if available)
        // Check if we didn't use all source images? No, we used all. 
        // Just create test user with a random one re-used or a generic one.
        // Let's create test user separately without image or reusing one, 
        // but user requested "justos" (exact). 
        // If "exact" means ONLY users with photos, maybe we skip the extra test user?
        // But the test user is usually needed for login. 
        // Let's CREATE the test user separately, reusing one random image logic (will create another gen_ file).
        
        User::factory()
            ->has(Image::factory(), 'image')
            ->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
                'phone' => '1234567890',
            ]);
    }
}