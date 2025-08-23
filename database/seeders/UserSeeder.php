<?php

namespace Database\Seeders;

use App\Models\Roles;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cooperation = \App\Models\Cooperation::first();
                $user = User::create([
            'cooperation_id' => $cooperation ? $cooperation->id : 1,
            'member_number' => 'A001',
            'name' => 'Admin Koperasi',
            'email' => 'admin@koperasi-sekolah1.test',
            'phone' => '08123456780',
            'password' => bcrypt(env('SEED_DEFAULT_PASSWORD')),
            'address' => 'Jl. Pendidikan No. 1',
            'birth_date' => '1990-01-01',
            'gender' => 'male',
            'job' => 'Administrator',
            'profile_photo' => null,
            'join_date' => now(),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Assign admin role to the user
        $adminRole = Roles::where('name', 'admin')
            ->where('cooperation_id', $cooperation->id)
            ->first();

        if ($adminRole) {
            UserRole::create([
                'user_id' => $user->id,
                'role_id' => $adminRole->id,
            ]);
        }
    }
}
