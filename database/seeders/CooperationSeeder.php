<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CooperationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Cooperation::create([
            'name' => 'Koperasi Sekolah 1',
            'code' => 'KS1',
            'address' => 'Jl. Pendidikan No. 1',
            'phone' => '08123456789',
            'email' => 'info@koperasi-sekolah1.test',
            'logo_url' => null,
            'is_active' => true,
        ]);
    }
}
