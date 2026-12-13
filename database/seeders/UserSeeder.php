<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Cooperation;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cooperation = Cooperation::first();
        $cooperationId = $cooperation ? $cooperation->id : 1;

        // Create users for each role
        $users = [
            [
                'role' => 'admin',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'ADM001',
                    'name' => 'Administrator Koperasi',
                    'email' => 'admin@koperasi-arraudoh.test',
                    'phone' => '08123456789',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Administrasi No. 1, Jakarta',
                    'birth_date' => '1985-01-15',
                    'gender' => 'male',
                    'job' => 'Administrator',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ],
            [
                'role' => 'manager',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'MGR001',
                    'name' => 'Manager Koperasi',
                    'email' => 'manager@koperasi-arraudoh.test',
                    'phone' => '08123456788',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Manajemen No. 2, Jakarta',
                    'birth_date' => '1987-03-20',
                    'gender' => 'female',
                    'job' => 'Manager',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ],
            [
                'role' => 'cashier',
                'data' => [
                    'cooperation_id' => $cooperationId,
                    'member_number' => 'CSH001',
                    'name' => 'Kasir Koperasi',
                    'email' => 'kasir@koperasi-arraudoh.test',
                    'phone' => '08123456787',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Kasir No. 3, Jakarta',
                    'birth_date' => '1992-06-10',
                    'gender' => 'female',
                    'job' => 'Kasir',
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
                    'member_number' => 'BND001',
                    'name' => 'Bendahara Koperasi',
                    'email' => 'bendahara@koperasi-arraudoh.test',
                    'phone' => '08123456786',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Bendahara No. 4, Jakarta',
                    'birth_date' => '1988-09-25',
                    'gender' => 'male',
                    'job' => 'Bendahara',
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
                    'member_number' => 'KPL001',
                    'name' => 'Kepala Yayasan',
                    'email' => 'kepalayayasan@koperasi-arraudoh.test',
                    'phone' => '08123456785',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Kepala Yayasan No. 5, Jakarta',
                    'birth_date' => '1982-12-05',
                    'gender' => 'male',
                    'job' => 'Kepala Yayasan',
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
                    'member_number' => 'AGT001',
                    'name' => 'Anggota Pertama',
                    'email' => 'anggota1@koperasi-arraudoh.test',
                    'phone' => '08123456784',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Anggota No. 6, Jakarta',
                    'birth_date' => '1995-04-15',
                    'gender' => 'female',
                    'job' => 'Guru',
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
                    'member_number' => 'AGT002',
                    'name' => 'Anggota Kedua',
                    'email' => 'anggota2@koperasi-arraudoh.test',
                    'phone' => '08123456783',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Anggota No. 7, Jakarta',
                    'birth_date' => '1993-08-22',
                    'gender' => 'male',
                    'job' => 'Staff',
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
                    'member_number' => 'AGT003',
                    'name' => 'Anggota Ketiga',
                    'email' => 'anggota3@koperasi-arraudoh.test',
                    'phone' => '08123456782',
                    'password' => bcrypt(env('SEED_DEFAULT_PASSWORD') ?: \Illuminate\Support\Str::random(24)),
                    'address' => 'Jl. Anggota No. 8, Jakarta',
                    'birth_date' => '1990-11-30',
                    'gender' => 'female',
                    'job' => 'Karyawan',
                    'profile_photo' => null,
                    'join_date' => now(),
                    'is_active' => true,
                    'email_verified_at' => now(),
                ]
            ]
        ];

        foreach ($users as $userData) {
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
                    // Check if role assignment already exists
                    $existingRole = UserRole::where('user_id', $user->id)
                        ->where('role_id', $role->id)
                        ->first();
                    
                    if (!$existingRole) {
                        UserRole::create([
                            'user_id' => $user->id,
                            'role_id' => $role->id,
                        ]);
                    }
                }
                
                echo "✅ Created user: {$userData['data']['name']} ({$userData['data']['email']}) with role: {$userData['role']}\n";
            } else {
                echo "⚠️  User already exists: {$userData['data']['email']}\n";
            }
        }

        echo "\n📊 User Seeding Summary:\n";
        echo "Total users created: " . count($users) . "\n";
        echo "Roles covered: admin, manager, cashier, bendahara, kepalayayasan, anggota\n";
        echo "\n🔑 Login Credentials (all users):\n";
        echo "Password: password\n";
        echo "\n📧 Test Email Accounts:\n";
        foreach ($users as $userData) {
            echo "- {$userData['data']['email']} ({$userData['role']})\n";
        }
    }
}
