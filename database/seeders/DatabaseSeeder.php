<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            return;
        }

        $office = User::firstOrCreate(
            ['email' => 'office@example.com'],
            ['name' => 'Kantor Demo', 'password' => 'password', 'role' => 'office'],
        );

        $office->office()->firstOrCreate([], [
            'company_name' => 'Kantor Demo',
            'phone' => '081200000000',
            'address' => 'Jl. Thamrin 1, Jakarta Pusat',
        ]);

        $catalog = [
            [
                'name' => 'Dapur Ibu',
                'email' => 'merchant1@example.com',
                'company_name' => 'Dapur Ibu',
                'phone' => '081200000001',
                'address' => 'Jl. Merdeka 10, Jakarta Pusat',
                'description' => 'Masakan rumahan untuk rapat dan acara kantor.',
                'menus' => [
                    ['name' => 'Nasi Ayam Bakar', 'description' => 'Nasi putih dengan ayam bakar dan sambal.', 'price' => 30000, 'category' => 'Nasi & Lauk'],
                    ['name' => 'Tempe Orek', 'description' => 'Tempe goreng dengan bumbu manis pedas.', 'price' => 8000, 'category' => 'Lauk Pauk'],
                    ['name' => 'Tumis Sayur', 'description' => 'Tumis sayuran segar.', 'price' => 15000, 'category' => 'Sayuran'],
                    ['name' => 'Es Teh', 'description' => 'Teh manis dingin.', 'price' => 5000, 'category' => 'Minuman'],
                ],
            ],
            [
                'name' => 'Katering Sehat',
                'email' => 'merchant2@example.com',
                'company_name' => 'Katering Sehat',
                'phone' => '081200000002',
                'address' => 'Jl. Sudirman 20, Jakarta Selatan',
                'description' => 'Menu sehat rendah minyak, cocok untuk makan siang kantor.',
                'menus' => [
                    ['name' => 'Nasi Merah + Ayam Panggang', 'description' => 'Nasi merah dengan ayam panggang tanpa minyak.', 'price' => 35000, 'category' => 'Nasi & Lauk'],
                    ['name' => 'Salad Buah', 'description' => 'Potongan buah segar.', 'price' => 20000, 'category' => 'Camilan'],
                    ['name' => 'Air Mineral', 'description' => 'Botol air mineral 600 ml.', 'price' => 4000, 'category' => 'Minuman'],
                ],
            ],
            [
                'name' => 'Snack Kantor',
                'email' => 'merchant3@example.com',
                'company_name' => 'Snack Kantor',
                'phone' => '081200000003',
                'address' => 'Jl. Gatot Subroto 5, Jakarta Selatan',
                'description' => 'Camilan dan paket snack untuk meeting.',
                'menus' => [
                    ['name' => 'Paket Snack Meeting', 'description' => 'Snack kotak untuk rapat.', 'price' => 25000, 'category' => 'Paket'],
                    ['name' => 'Risoles', 'description' => 'Risoles isi ayam dan sayur.', 'price' => 8000, 'category' => 'Camilan'],
                    ['name' => 'Paket Coffee Break', 'description' => 'Kopi, teh, dan aneka kue untuk jeda rapat.', 'price' => 30000, 'category' => 'Paket'],
                ],
            ],
        ];

        foreach ($catalog as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'password' => 'password', 'role' => 'merchant'],
            );

            $merchant = $user->merchant()->firstOrCreate([], [
                'company_name' => $data['company_name'],
                'phone' => $data['phone'],
                'address' => $data['address'],
                'description' => $data['description'],
            ]);

            foreach ($data['menus'] as $menu) {
                $merchant->menus()->firstOrCreate(['name' => $menu['name']], $menu);
            }
        }
    }
}
