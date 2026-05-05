<?php
namespace Database\Seeders;

use App\Models\{User, Package};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Admin
        User::create([
            'name'     => 'Admin LaundryKu',
            'email'    => 'admin@laundry.com',
            'phone'    => '081234567890',
            'address'  => 'Jl. Admin No. 1',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // User contoh
        User::create([
            'name'     => 'Budi Santoso',
            'email'    => 'budi@example.com',
            'phone'    => '082345678901',
            'address'  => 'Jl. Merdeka No. 10',
            'password' => Hash::make('password'),
            'role'     => 'user',
        ]);

        // Paket
        $packages = [
            ['name'=>'Reguler Kiloan',    'type'=>'kiloan',  'price'=>7000,  'estimated_days'=>3, 'description'=>'Cuci + setrika per kg, selesai 3 hari.'],
            ['name'=>'Express Kiloan',    'type'=>'express', 'price'=>12000, 'estimated_days'=>1, 'description'=>'Cuci + setrika per kg, selesai dalam 24 jam.'],
            ['name'=>'Cuci Satuan',       'type'=>'satuan',  'price'=>15000, 'estimated_days'=>3, 'description'=>'Cuci per pcs untuk pakaian khusus.'],
            ['name'=>'Setrika Saja',      'type'=>'satuan',  'price'=>5000,  'estimated_days'=>1, 'description'=>'Setrika saja per pcs.'],
            ['name'=>'Sepatu',            'type'=>'satuan',  'price'=>35000, 'estimated_days'=>3, 'description'=>'Cuci sepatu per pasang.'],
            ['name'=>'Karpet / Selimut',  'type'=>'satuan',  'price'=>50000, 'estimated_days'=>4, 'description'=>'Cuci karpet atau selimut tebal per pcs.'],
        ];

        foreach ($packages as $p) {
            Package::create(array_merge($p, ['is_active' => true]));
        }
    }
}
