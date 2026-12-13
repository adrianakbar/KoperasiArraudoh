<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Cooperation;
use Illuminate\Database\Seeder;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * Creates simple test users for login redirect testing
     */
    public function run(): void
    {
        $cooperation = Cooperation::first();
        $cooperationId = $cooperation ? $cooperation->id : 1;

        // Simple test users for login redirect testing
        $testUsers = [
            [
                'role' => 'admin',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'TEST_ADM',
                    'name' => 'Test Admin',
                    'email' => 'admin@test.com',
                    'phone' => '08111111111',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Test Address Admin',
                    'birth_date' => '1985-01-01',
                    'gender' => 'male',
                    'job' => 'Test Admin',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ],
            [
                'role' => 'anggota',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'TEST_AGT',
                    'name' => 'Test Anggota',
                    'email' => 'anggota@test.com',
                    'phone' => '08111111112',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Test Address Anggota',
                    'birth_date' => '1990-01-01',
                    'gender' => 'female',
                    'job' => 'Test Anggota',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ],
            [
                'role' => 'bendahara',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'TEST_BND',
                    'name' => 'Test Bendahara',
                    'email' => 'bendahara@test.com',
                    'phone' => '08111111113',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Test Address Bendahara',
                    'birth_date' => '1988-01-01',
                    'gender' => 'male',
                    'job' => 'Test Bendahara',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ],
            [
                'role' => 'kepalayayasan',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'TEST_KPL',
                    'name' => 'Test Kepala Yayasan',
                    'email' => 'kepalayayasan@test.com',
                    'phone' => '08111111114',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Test Address Kepala Yayasan',
                    'birth_date' => '1982-01-01',
                    'gender' => 'male',
                    'job' => 'Test Kepala Yayasan',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ]
        ];

        foreach ($testUsers as $userData) {
            // Check if user already exists
            $existingUser = User::where('email', $userData['data']['email'])->first();
            
            if (!$existingUser) {
                // Create user
                $user = User::create($userData['data']);
                
                // Get role and assign to user
                $role = Roles::where('name', $userData['role'])
                    ->where('cooperation_id', $cooperationId)
                    ->first();

                if ($role) {
                    UserRole::create([
                        'user_id' => $user->id,
                        'role_id' => $role->id,
                    ]);
                }
                
                echo "✅ Created test user: {$userData['data']['name']} ({$userData['data']['email']}) with role: {$userData['role']}\n";
            } else {
                echo "⚠️  Test user already exists: {$userData['data']['email']}\n";
            }
        }

        echo "\n🧪 Test User Summary:\n";
        echo "Created simple test users for login redirect testing\n";
        echo "Password for all test users: password\n";
        echo "\n📧 Test Login Accounts:\n";
        foreach ($testUsers as $userData) {
            echo "- {$userData['data']['email']} (Role: {$userData['role']})\n";
        }
    }
}