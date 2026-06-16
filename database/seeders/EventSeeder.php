<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Bikin 1 user admin/gatekeeper buat login nanti
        \App\Models\User::create([
            'name' => 'Panitia Ganteng',
            'email' => 'admin@festivo.com',
            'password' => bcrypt('password'), // passwordnya: password
            'role' => 'gatekeeper' // sesuai enum di migrasi tadi
        ]);

        // Bikin User biasa
        \App\Models\User::create([
            'name' => 'Budi Peserta',
            'email' => 'budi@gmail.com',
            'password' => bcrypt('password'),
            'role' => 'user'
        ]);

        // Bikin Event Konser
        \App\Models\Event::create([
            'name' => 'Konser Amal Teknik Informatika',
            'slug' => 'konser-amal-ti-2025',
            'description' => 'Konser meriah mengundang guest star papan atas untuk donasi lab komputer.',
            'start_time' => now()->addDays(14), // 2 minggu lagi
            'location' => 'Auditorium Kampus Utama',
            'price' => 50000,
            'quota' => 100 // Stok cuma 100
        ]);

        // Bikin Event Seminar
        \App\Models\Event::create([
            'name' => 'Seminar AI untuk Masa Depan',
            'slug' => 'seminar-ai-2025',
            'description' => 'Bahas tuntas soal LLM dan Neural Network bareng pakar.',
            'start_time' => now()->addDays(5),
            'location' => 'Zoom Meeting',
            'price' => 15000,
            'quota' => 500
        ]);
    }
}
