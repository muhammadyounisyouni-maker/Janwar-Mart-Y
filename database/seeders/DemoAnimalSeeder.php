<?php

namespace Database\Seeders;

use App\Models\AdminNotification;
use App\Models\Category;
use App\Models\Listing;
use App\Models\ListingImage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class DemoAnimalSeeder extends Seeder
{
    /**
     * Adds clearly labelled demo listings without touching real sellers' ads.
     * Safe to run more than once.
     */
    public function run(): void
    {
        $seller = User::where('email', 'demo-seller@janwarmart.test')->first();

        if (!$seller) {
            // Pick an unused demo-only phone so seeding cannot collide with a real user.
            $demoPhone = '03000000000';
            while (User::where('phone', $demoPhone)->exists()) {
                $demoPhone = '03'.str_pad((string) ((int) substr($demoPhone, 2) + 1), 9, '0', STR_PAD_LEFT);
            }

            $seller = User::create([
                'name' => 'Janwar Mart Demo Seller',
                'phone' => $demoPhone,
                'email' => 'demo-seller@janwarmart.test',
                'password' => Str::random(48),
                'role' => 'seller',
                'city' => 'lhr',
                'plan' => 'gold',
                'status' => 'active',
            ]);
        }

        $animals = [
            // 8 cows
            ['cow', 'Demo Cow 01 - Sahiwal', 'Sahiwal', '3 years', '420 kg', 285000, 'lhr', 'img2.jpg'],
            ['cow', 'Demo Cow 02 - Cholistani', 'Cholistani', '4 years', '460 kg', 315000, 'mul', 'img2.jpg'],
            ['cow', 'Demo Cow 03 - Red Sindhi', 'Red Sindhi', '2.5 years', '390 kg', 260000, 'khi', 'img6.webp'],
            ['cow', 'Demo Cow 04 - Friesian Cross', 'Friesian Cross', '3 years', '480 kg', 340000, 'fsd', 'img2.jpg'],
            ['cow', 'Demo Cow 05 - Sahiwal', 'Sahiwal', '5 years', '500 kg', 360000, 'isb', 'img6.webp'],
            ['cow', 'Demo Cow 06 - Dhanni', 'Dhanni', '2 years', '350 kg', 225000, 'lhr', 'img2.jpg'],
            ['cow', 'Demo Cow 07 - Achai', 'Achai', '3 years', '370 kg', 245000, 'mul', 'img6.webp'],
            ['cow', 'Demo Cow 08 - Cross Breed', 'Cross Breed', '4 years', '440 kg', 300000, 'fsd', 'img2.jpg'],

            // 8 buffaloes
            ['buffalo', 'Demo Buffalo 01 - Nili Ravi', 'Nili Ravi', '4 years', '620 kg', 420000, 'lhr', 'img3.jpg'],
            ['buffalo', 'Demo Buffalo 02 - Kundhi', 'Kundhi', '3 years', '560 kg', 385000, 'khi', 'img3.jpg'],
            ['buffalo', 'Demo Buffalo 03 - Nili Ravi', 'Nili Ravi', '5 years', '650 kg', 455000, 'mul', 'img7.webp'],
            ['buffalo', 'Demo Buffalo 04 - Azikheli', 'Azikheli', '3 years', '540 kg', 370000, 'fsd', 'img3.jpg'],
            ['buffalo', 'Demo Buffalo 05 - Kundhi', 'Kundhi', '4 years', '590 kg', 405000, 'isb', 'img7.webp'],
            ['buffalo', 'Demo Buffalo 06 - Nili Ravi', 'Nili Ravi', '2.5 years', '510 kg', 350000, 'lhr', 'img3.jpg'],
            ['buffalo', 'Demo Buffalo 07 - Cross Breed', 'Cross Breed', '3 years', '570 kg', 390000, 'mul', 'img7.webp'],
            ['buffalo', 'Demo Buffalo 08 - Kundhi', 'Kundhi', '4.5 years', '630 kg', 435000, 'khi', 'img3.jpg'],

            // 7 goats
            ['goat', 'Demo Goat 01 - Beetal', 'Beetal', '18 months', '48 kg', 58000, 'lhr', 'img4.jpg'],
            ['goat', 'Demo Goat 02 - Kamori', 'Kamori', '2 years', '52 kg', 72000, 'khi', 'img8.webp'],
            ['goat', 'Demo Goat 03 - Teddy', 'Teddy', '1 year', '28 kg', 32000, 'mul', 'img4.jpg'],
            ['goat', 'Demo Goat 04 - Nachi', 'Nachi', '2 years', '45 kg', 55000, 'fsd', 'img8.webp'],
            ['goat', 'Demo Goat 05 - Beetal', 'Beetal', '2.5 years', '56 kg', 68000, 'isb', 'img4.jpg'],
            ['goat', 'Demo Goat 06 - Dera Din Panah', 'Dera Din Panah', '18 months', '42 kg', 49000, 'mul', 'img8.webp'],
            ['goat', 'Demo Goat 07 - Teddy', 'Teddy', '14 months', '30 kg', 35000, 'lhr', 'img4.jpg'],

            // 7 sheep
            ['sheep', 'Demo Sheep 01 - Kajli', 'Kajli', '2 years', '58 kg', 62000, 'fsd', 'img5.jpg'],
            ['sheep', 'Demo Sheep 02 - Lohi', 'Lohi', '18 months', '48 kg', 52000, 'lhr', 'img9.webp'],
            ['sheep', 'Demo Sheep 03 - Thalli', 'Thalli', '2 years', '55 kg', 59000, 'mul', 'img5.jpg'],
            ['sheep', 'Demo Sheep 04 - Salt Range', 'Salt Range', '3 years', '64 kg', 70000, 'isb', 'img9.webp'],
            ['sheep', 'Demo Sheep 05 - Kajli', 'Kajli', '18 months', '46 kg', 50000, 'fsd', 'img5.jpg'],
            ['sheep', 'Demo Sheep 06 - Lohi', 'Lohi', '2.5 years', '60 kg', 65000, 'lhr', 'img9.webp'],
            ['sheep', 'Demo Sheep 07 - Thalli', 'Thalli', '2 years', '53 kg', 57000, 'mul', 'img5.jpg'],

            // 4 horses
            ['horse', 'Demo Horse 01 - Nukra', 'Nukra', '5 years', '430 kg', 550000, 'lhr', 'horse-pasture.jpg'],
            ['horse', 'Demo Horse 02 - Marwari', 'Marwari', '4 years', '400 kg', 480000, 'mul', 'horse-pasture.jpg'],
            ['horse', 'Demo Horse 03 - Arabian Cross', 'Arabian Cross', '6 years', '450 kg', 620000, 'khi', 'horse-pasture.jpg'],
            ['horse', 'Demo Horse 04 - Local Cross', 'Local Cross', '3 years', '380 kg', 390000, 'fsd', 'horse-pasture.jpg'],
        ];

        $categories = Category::whereIn('key', ['cow', 'buffalo', 'goat', 'sheep', 'horse'])->get()->keyBy('key');
        $imageDirectory = storage_path('app/public/demo_animals');
        File::ensureDirectoryExists($imageDirectory);
        $notificationListing = null;

        foreach ($animals as [$categoryKey, $title, $breed, $age, $weight, $price, $city, $image]) {
            $category = $categories->get($categoryKey);
            if (!$category) {
                continue;
            }

            $sourceImage = public_path('img/'.$image);
            $imageName = 'demo-'.Str::slug($title).'.'.pathinfo($image, PATHINFO_EXTENSION);
            $storedImage = $imageDirectory.'/'.$imageName;
            if (File::exists($sourceImage) && !File::exists($storedImage)) {
                File::copy($sourceImage, $storedImage);
            }

            $listing = Listing::updateOrCreate(
                ['owner_id' => $seller->id, 'title' => $title],
                [
                    'category_id' => $category->id,
                    'price' => $price,
                    'city' => $city,
                    'age' => $age,
                    'breed' => $breed,
                    'weight' => $weight,
                    'descr' => 'DEMO LISTING: Sample animal for website preview only. This is not a real animal or a real seller offer.',
                    'status' => 'active',
                    'verified' => false,
                    'approved_at' => now(),
                    'contact' => $seller->phone,
                ]
            );

            $relativePath = 'demo_animals/'.$imageName;
            ListingImage::updateOrCreate(
                ['listing_id' => $listing->id, 'position' => 0],
                ['path' => $relativePath]
            );

            if (!$notificationListing) {
                $notificationListing = $listing;
            }
        }

        if ($notificationListing) {
            $notificationText = "DEMO: New ad {$notificationListing->ref} from {$seller->name} published; seller verification is separate";
            AdminNotification::firstOrCreate(
                ['text' => $notificationText, 'listing_id' => $notificationListing->id],
                ['icon' => '🐄', 'created_at' => now()]
            );
        }

        $this->command?->info('Janwar Mart demo animals seeded (34 listings; safe to rerun).');
    }
}
