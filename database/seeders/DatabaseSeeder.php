<?php

namespace Database\Seeders;

use App\Models\DoctorProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        $products = [
            ['name' => 'Royal Canin Dog Food 3kg', 'category' => 'Makanan Anjing', 'description' => 'Pakan kering premium untuk anjing dewasa, kaya protein.', 'price' => 185000, 'stock' => 25],
            ['name' => 'Whiskas Cat Food 1.2kg', 'category' => 'Makanan Kucing', 'description' => 'Pakan kering rasa tuna untuk kucing dewasa.', 'price' => 65000, 'stock' => 40],
            ['name' => 'Mainan Bola Karet Anjing', 'category' => 'Mainan', 'description' => 'Bola karet anti gigit, aman untuk anjing segala usia.', 'price' => 35000, 'stock' => 60],
            ['name' => 'Pasir Kucing Gumpal 5L', 'category' => 'Perlengkapan', 'description' => 'Pasir kucing wangi lavender, mudah menggumpal & menyerap bau.', 'price' => 42000, 'stock' => 50],
            ['name' => 'Shampoo Hewan Anti Kutu 250ml', 'category' => 'Perawatan', 'description' => 'Shampoo herbal untuk membasmi kutu pada kucing & anjing.', 'price' => 38000, 'stock' => 30],
            ['name' => 'Kandang Lipat Kucing/Anjing Kecil', 'category' => 'Perlengkapan', 'description' => 'Kandang lipat portable, mudah dibawa untuk travelling.', 'price' => 250000, 'stock' => 10],
            ['name' => 'Vitamin Bulu Kucing 100tab', 'category' => 'Kesehatan', 'description' => 'Suplemen untuk bulu lebih sehat & berkilau.', 'price' => 55000, 'stock' => 35],
            ['name' => 'Tempat Makan Stainless Steel', 'category' => 'Perlengkapan', 'description' => 'Mangkuk makan anti karat, mudah dibersihkan.', 'price' => 28000, 'stock' => 45],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }

        $doctors = [
            [
                'name' => 'drh. Anisa Putri',
                'email' => 'anisa.doctor@example.com',
                'specialization' => 'Dokter Hewan Umum',
                'experience_years' => 6,
                'clinic_address' => 'Klinik Hewan Sehat, Jl. Mayjend Sungkono No. 12, Surabaya',
                'rating' => 4.8,
                'bio' => 'Berpengalaman menangani kucing & anjing, fokus pada vaksinasi dan kesehatan umum.',
                'consultation_fee' => 75000,
            ],
            [
                'name' => 'drh. Bagas Wirawan',
                'email' => 'bagas.doctor@example.com',
                'specialization' => 'Spesialis Bedah Hewan Kecil',
                'experience_years' => 9,
                'clinic_address' => 'Pet Care Clinic, Jl. Darmo Permai III, Surabaya',
                'rating' => 4.9,
                'bio' => 'Spesialis bedah minor & sterilisasi kucing/anjing.',
                'consultation_fee' => 120000,
            ],
            [
                'name' => 'drh. Citra Dewi',
                'email' => 'citra.doctor@example.com',
                'specialization' => 'Dokter Hewan Eksotis & Unggas',
                'experience_years' => 4,
                'clinic_address' => 'Exotic Pet Clinic, Jl. Kertajaya Indah, Surabaya',
                'rating' => 4.6,
                'bio' => 'Menangani hewan eksotis seperti kelinci, reptil, dan burung.',
                'consultation_fee' => 90000,
            ],
        ];

        foreach ($doctors as $doctor) {
            $user = User::firstOrCreate(
                ['email' => $doctor['email']],
                [
                    'name' => $doctor['name'],
                    'password' => Hash::make('password'),
                    'role' => 'doctor',
                ]
            );

            DoctorProfile::firstOrCreate(
                ['id_user' => $user->id],
                [
                    'specialization' => $doctor['specialization'],
                    'experience_years' => $doctor['experience_years'],
                    'clinic_address' => $doctor['clinic_address'],
                    'rating' => $doctor['rating'],
                    'bio' => $doctor['bio'],
                    'consultation_fee' => $doctor['consultation_fee'],
                ]
            );
        }
    }
}
