<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Registrant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name'        => 'Laptop DevBook Pro 14',
                'category'    => 'Elektronik',
                'price'       => 12500000,
                'stock'       => 14,
                'description' => 'Laptop ringan bertenaga untuk pengembangan web Laravel, Docker, dan kompilasi proyek.',
            ],
            [
                'name'        => 'Mechanical Keyboard Tactile',
                'category'    => 'Aksesoris',
                'price'       => 785000,
                'stock'       => 28,
                'description' => 'Keyboard mekanikal 75% hot-swappable nyaman untuk sesi ngoding panjang.',
            ],
            [
                'name'        => 'Monitor IPS 27" QHD',
                'category'    => 'Elektronik',
                'price'       => 3490000,
                'stock'       => 9,
                'description' => 'Layar lega beresolusi 2560x1440 untuk split-screen IDE dan browser.',
            ],
            [
                'name'        => 'Mouse Ergonomis Wireless',
                'category'    => 'Aksesoris',
                'price'       => 420000,
                'stock'       => 35,
                'description' => 'Desain ergonomis multi-device Bluetooth & 2.4GHz dengan baterai tahan lama.',
            ],
            [
                'name'        => 'Buku Panduan Clean Code Laravel',
                'category'    => 'Literatur',
                'price'       => 145000,
                'stock'       => 40,
                'description' => 'Referensi praktis arsitektur MVC, Eloquent ORM, Blade, dan validasi form Laravel.',
            ],
            [
                'name'        => 'Headset Studio Noise Cancelling',
                'category'    => 'Audio',
                'price'       => 1190000,
                'stock'       => 18,
                'description' => 'Audio jernih dengan peredam bising aktif untuk fokus belajar dan meeting daring.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }

        $registrants = [
            [
                'nama'     => 'Alya Rahmawati',
                'nrp'      => '5025241012',
                'email'    => 'alya.rahmawati@student.test',
                'kelas'    => 'PBKK C',
                'telepon'  => '081234567890',
                'password' => Hash::make('rahasia123'),
            ],
            [
                'nama'     => 'Rizky Pratama',
                'nrp'      => '5025241045',
                'email'    => 'rizky.pratama@student.test',
                'kelas'    => 'PBKK D',
                'telepon'  => '082198765432',
                'password' => Hash::make('rahasia123'),
            ],
        ];

        foreach ($registrants as $reg) {
            Registrant::updateOrCreate(['nrp' => $reg['nrp']], $reg);
        }
    }
}
