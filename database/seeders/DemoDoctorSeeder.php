<?php

namespace Database\Seeders;

use App\Models\AdminNotification;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDoctorSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'demo-doctor@janwarmart.test')->first();

        if (!$user) {
            $demoPhone = '03000001000';
            while (User::where('phone', $demoPhone)->exists()) {
                $demoPhone = '03'.str_pad((string) ((int) substr($demoPhone, 2) + 1), 9, '0', STR_PAD_LEFT);
            }

            $user = User::create([
                'name' => 'Dr. Demo Veterinarian',
                'phone' => $demoPhone,
                'email' => 'demo-doctor@janwarmart.test',
                'password' => Str::random(48),
                'role' => 'doctor',
                'city' => 'lhr',
                'status' => 'active',
            ]);
        }

        $doctor = Doctor::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => 'Dr. Demo Veterinarian',
                'phone' => $user->phone,
                'email' => $user->email,
                'qual' => 'DVM (DEMO)',
                'uni' => 'Demo University',
                'reg' => 'DEMO-REG-001',
                'exp' => 5,
                'clinic' => 'Demo Veterinary Clinic',
                'city' => 'lhr',
                'addr' => 'DEMO DATA ONLY - not a real clinic',
                'consent' => true,
                'status' => 'pending',
                'note' => 'DEMO DATA ONLY. Credentials have not been verified.',
            ]
        );

        if ($doctor->wasRecentlyCreated) {
            $doctor->histories()->create([
                'status' => 'pending',
                'note' => 'DEMO DATA ONLY. Credentials have not been verified.',
                'created_at' => now(),
            ]);
        }

        $notificationText = "DEMO: Doctor registration for {$doctor->name} ({$doctor->ref}) is waiting for verification.";
        AdminNotification::firstOrCreate(
            ['text' => $notificationText],
            ['icon' => '🩺', 'created_at' => now()]
        );

        $this->command?->info('Janwar Mart demo doctor and admin notification seeded (safe to rerun).');
    }
}
