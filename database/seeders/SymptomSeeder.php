<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Diagnosis;
use Illuminate\Support\Facades\DB;

class SymptomSeeder extends Seeder
{
    public function run(): void
    {
        // Data sudah ada di Model, jadi seeder ini opsional
        // Hanya untuk demonstrasi jika ingin menyimpan gejala di database
        
        // Contoh: Menambahkan data diagnosa dummy
        DB::table('diagnoses')->insert([
            [
                'patient_name' => 'Budi Santoso',
                'age' => 65,
                'gender' => 'male',
                'symptoms' => json_encode(['G1', 'G2', 'G3', 'G4']),
                'matched_rules' => json_encode(['R1' => 80]),
                'result_disease' => 'Katarak',
                'confidence_level' => 80.00,
                'recommendation' => 'Segera konsultasi ke dokter spesialis mata untuk pemeriksaan lensa dan kemungkinan operasi katarak.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}