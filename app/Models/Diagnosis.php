<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Diagnosis extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_name',
        'age',
        'gender',
        'symptoms',
        'all_answers',
        'matched_rules',
        'result_disease',
        'confidence_level',
        'answer_stats',
        'recommendation'
    ];

    protected $casts = [
        'symptoms' => 'array',
        'all_answers' => 'array',
        'matched_rules' => 'array',
        'answer_stats' => 'array',
        'confidence_level' => 'decimal:2'
    ];

    // Static symptoms data - 30 gejala
    public static $symptoms = [
        'G1' => 'Warna benda terlihat makin pudar atau kekuningan secara perlahan',
        'G2' => 'Kesulitan melihat di ruangan gelap atau malam hari',
        'G3' => 'Cahaya terasa sangat menyilaukan dan mengganggu',
        'G4' => 'Pandangan menjadi kabur sedikit demi sedikit',
        'G5' => 'Muncul bercak putih/kekuningan di tengah mata',
        'G6' => 'Cahaya tampak dikelilingi lingkaran berwarna pelangi',
        'G7' => 'Mata terasa seperti ditekan dari dalam',
        'G8' => 'Muncul sakit kepala kuat yang terasa sampai ke belakang mata',
        'G9' => 'Rasa sakit pada bola mata muncul tiba-tiba',
        'G10' => 'Pandangan kabur disertai rasa mual atau muntah',
        'G11' => 'Air mata keluar lebih banyak tanpa alasan jelas',
        'G12' => 'Mata terasa mengganjal seperti ada pasir halus',
        'G13' => 'Bagian putih mata tampak memerah',
        'G14' => 'Mata mengeluarkan belek atau cairan lengket',
        'G15' => 'Mata terasa cepat silau dengan cahaya terang',
        'G16' => 'Tampak bintik-bintik kecil atau bayangan melayang',
        'G17' => 'Muncul kilatan cahaya singkat seperti cahaya kamera',
        'G18' => 'Garis lurus tampak berbelok-belok atau bergelombang',
        'G19' => 'Pandangan terasa kabur secara mendadak',
        'G20' => 'Muncul bayangan gelap seperti tirai menutupi pandangan',
        'G21' => 'Mata terasa berat dan mudah lelah',
        'G22' => 'Permukaan mata terasa perih dan mengganjal',
        'G23' => 'Air mata keluar terlalu banyak sebagai reaksi',
        'G24' => 'Cahaya terasa menyilaukan meski tidak terlalu terang',
        'G25' => 'Mata terasa panas, perih, atau seperti terbakar',
        'G26' => 'Warna objek terlihat tidak cerah dan tampak kusam',
        'G27' => 'Pusat penglihatan perlahan menjadi semakin buram',
        'G28' => 'Detail wajah orang terlihat kabur',
        'G29' => 'Garis pada benda terlihat bengkok atau tidak rata',
        'G30' => 'Bagian tengah pandangan tampak gelap atau berkabut',
    ];

    // Static diseases data
    public static $diseases = [
        'P1' => [
            'name' => 'Katarak',
            'description' => 'Kondisi dimana lensa mata menjadi keruh.',
            'recommendation' => 'Konsultasi dengan dokter mata untuk evaluasi lebih lanjut. Operasi katarak mungkin diperlukan jika mengganggu penglihatan.',
            'symptoms' => ['G1', 'G2', 'G3', 'G4', 'G5'],
            'emergency' => false,
            'priority' => 1
        ],
        'P2' => [
            'name' => 'Glaukoma Akut',
            'description' => 'Tekanan intraokular tinggi yang merusak saraf optik.',
            'recommendation' => 'KONDISI DARURAT! Segera ke dokter mata atau IGD. Penanganan medis segera diperlukan untuk mencegah kebutaan.',
            'symptoms' => ['G6', 'G7', 'G8', 'G9', 'G10'],
            'emergency' => true,
            'priority' => 2
        ],
        'P3' => [
            'name' => 'Konjungtivitis',
            'description' => 'Peradangan pada konjungtiva (selaput bening mata).',
            'recommendation' => 'Konsultasi dengan dokter mata. Hindari menggosok mata, gunakan obat tetes mata sesuai resep dokter.',
            'symptoms' => ['G11', 'G12', 'G13', 'G14', 'G15'],
            'emergency' => false,
            'priority' => 3
        ],
        'P4' => [
            'name' => 'Ablasio Retina',
            'description' => 'Retina terlepas dari jaringan pendukungnya.',
            'recommendation' => 'KONDISI DARURAT! Segera ke dokter mata atau IGD. Perlu penanganan bedah segera.',
            'symptoms' => ['G16', 'G17', 'G18', 'G19', 'G20'],
            'emergency' => true,
            'priority' => 4
        ],
        'P5' => [
            'name' => 'Sindrom Mata Kering',
            'description' => 'Produksi air mata tidak mencukupi.',
            'recommendation' => 'Gunakan air mata buatan sesuai kebutuhan. Hindari ruangan ber-AC terlalu lama. Konsultasi dengan dokter mata jika gejala menetap.',
            'symptoms' => ['G21', 'G22', 'G23', 'G24', 'G25'],
            'emergency' => false,
            'priority' => 5
        ],
        'P6' => [
            'name' => 'Degenerasi Makula',
            'description' => 'Kerusakan pada makula (bagian tengah retina).',
            'recommendation' => 'Konsultasi dengan dokter mata spesialis retina. Perlu pemeriksaan funduskopi dan OCT. Pengobatan tergantung jenis degenerasi makula.',
            'symptoms' => ['G26', 'G27', 'G28', 'G29', 'G30'],
            'emergency' => false,
            'priority' => 6
        ]
    ];

    // SEQUENTIAL EVALUATION METHOD
    public function inferDisease($selectedSymptoms)
    {
        $matchedRules = [];
        
        // Urutan evaluasi penyakit berdasarkan priority
        $diseaseEvaluationOrder = ['P1', 'P2', 'P3', 'P4', 'P5', 'P6'];
        
        $finalDisease = null;
        $maxConfidence = 0;
        $matchedDiseaseSymptoms = [];
        $evaluationLog = [];
        
        // SEQUENTIAL EVALUATION: P1 → P2 → P3 → P4 → P5 → P6
        foreach ($diseaseEvaluationOrder as $diseaseCode) {
            $disease = self::$diseases[$diseaseCode];
            $symptoms = $disease['symptoms'];
            $allSymptomsTrue = true;
            $matchedCount = 0;
            $failedSymptoms = [];
            
            // Cek apakah SEMUA gejala penyakit ini true
            foreach ($symptoms as $symptom) {
                if (in_array($symptom, $selectedSymptoms)) {
                    $matchedCount++;
                } else {
                    $allSymptomsTrue = false;
                    $failedSymptoms[] = $symptom;
                }
            }
            
            // Log evaluasi
            $evaluationLog[] = [
                'disease' => $diseaseCode,
                'disease_name' => $disease['name'],
                'symptoms' => $symptoms,
                'matched_count' => $matchedCount,
                'total_symptoms' => count($symptoms),
                'all_symptoms_true' => $allSymptomsTrue,
                'failed_symptoms' => $failedSymptoms
            ];
            
            // Jika SEMUA gejala true untuk penyakit ini
            if ($allSymptomsTrue) {
                $finalDisease = $diseaseCode;
                
                // Hitung confidence berdasarkan jumlah gejala yang cocok
                $confidence = $this->calculateConfidence($matchedCount, count($symptoms));
                $maxConfidence = $confidence;
                $matchedDiseaseSymptoms = $symptoms;
                
                // Catat rule yang cocok
                $matchedRules[] = [
                    'if' => $symptoms,
                    'then' => $diseaseCode,
                    'disease_name' => $disease['name'],
                    'confidence' => $confidence,
                    'matched_count' => $matchedCount,
                    'total_symptoms' => count($symptoms),
                    'all_symptoms_true' => true,
                    'evaluation_order' => array_search($diseaseCode, $diseaseEvaluationOrder) + 1
                ];
                
                // STOP evaluasi - sudah dapat penyakit yang valid
                break;
            } else {
                // Catat rule yang tidak cocok
                $matchedRules[] = [
                    'if' => $symptoms,
                    'then' => $diseaseCode,
                    'disease_name' => $disease['name'],
                    'confidence' => 0,
                    'matched_count' => $matchedCount,
                    'total_symptoms' => count($symptoms),
                    'all_symptoms_true' => false,
                    'failed_symptoms' => $failedSymptoms,
                    'evaluation_order' => array_search($diseaseCode, $diseaseEvaluationOrder) + 1,
                    'status' => 'failed - moving to next disease'
                ];
                
                // Lanjut evaluasi penyakit berikutnya
                continue;
            }
        }
        
        // Jika tidak ada penyakit yang SEMUA gejala-nya true
        if ($finalDisease === null) {
            // Fallback: cari penyakit dengan gejala terbanyak yang cocok
            $fallbackResult = $this->fallbackDiagnosis($selectedSymptoms);
            $finalDisease = $fallbackResult['disease'];
            $maxConfidence = $fallbackResult['confidence'];
            
            $matchedRules[] = [
                'if' => 'Fallback system activated',
                'then' => $finalDisease,
                'disease_name' => self::$diseases[$finalDisease]['name'],
                'confidence' => $maxConfidence,
                'note' => 'No disease matched all symptoms, using fallback system',
                'fallback_reason' => 'No complete symptom match found',
                'evaluation_log' => $evaluationLog
            ];
        }
        
        return [
            'disease_code' => $finalDisease,
            'disease_name' => self::$diseases[$finalDisease]['name'],
            'confidence' => round($maxConfidence),
            'matched_rules' => $matchedRules,
            'matched_symptoms' => $matchedDiseaseSymptoms,
            'evaluation_log' => $evaluationLog,
            'sequential_evaluation' => true
        ];
    }
    
    // Hitung confidence berdasarkan match count
    private function calculateConfidence($matchedCount, $totalSymptoms)
    {
        if ($matchedCount === $totalSymptoms) {
            // Semua gejala cocok - confidence tinggi
            return 95;
        }
        
        // Untuk fallback case (seharusnya tidak terjadi jika all true)
        $percentage = ($matchedCount / $totalSymptoms) * 100;
        
        if ($percentage >= 80) return 85;
        if ($percentage >= 60) return 70;
        if ($percentage >= 40) return 50;
        return 30;
    }
    
    // Fallback diagnosis jika tidak ada yang match semua gejala
    private function fallbackDiagnosis($selectedSymptoms)
    {
        $scores = [];
        
        foreach (self::$diseases as $diseaseCode => $disease) {
            $symptoms = $disease['symptoms'];
            $matchedCount = count(array_intersect($selectedSymptoms, $symptoms));
            $percentage = ($matchedCount / count($symptoms)) * 100;
            
            // Beri bonus score untuk penyakit emergency
            $emergencyBonus = $disease['emergency'] ? 20 : 0;
            $scores[$diseaseCode] = $percentage + $emergencyBonus;
        }
        
        // Cari penyakit dengan score tertinggi
        arsort($scores);
        $topDisease = array_key_first($scores);
        $topScore = $scores[$topDisease];
        
        // Jika ada tie (score sama), prioritaskan berdasarkan priority
        $ties = array_keys(array_filter($scores, fn($score) => $score === $topScore));
        
        if (count($ties) > 1) {
            // Cari yang priority tertinggi (angka kecil = priority tinggi)
            $highestPriority = PHP_INT_MAX;
            $selectedDisease = $ties[0];
            
            foreach ($ties as $diseaseCode) {
                if (self::$diseases[$diseaseCode]['priority'] < $highestPriority) {
                    $highestPriority = self::$diseases[$diseaseCode]['priority'];
                    $selectedDisease = $diseaseCode;
                }
            }
            
            $topDisease = $selectedDisease;
        }
        
        // Hitung confidence untuk fallback
        $matchedCount = count(array_intersect($selectedSymptoms, self::$diseases[$topDisease]['symptoms']));
        $confidence = $this->calculateConfidence($matchedCount, count(self::$diseases[$topDisease]['symptoms']));
        
        // Kurangi confidence karena ini fallback
        $confidence = max(40, $confidence - 20);
        
        return [
            'disease' => $topDisease,
            'confidence' => $confidence,
            'score' => $topScore,
            'is_fallback' => true
        ];
    }
}