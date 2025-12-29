<?php

namespace App\Http\Controllers;

use App\Models\Diagnosis;
use Illuminate\Http\Request;

class ExpertSystemController extends Controller
{
    // Halaman utama
    public function index()
    {
        return view('welcome');
    }

    // Halaman diagnosa (form gejala) - STEP BY STEP
    public function create()
    {
        $symptoms = Diagnosis::$symptoms;
        
        return view('diagnosis.create', [
            'symptoms' => $symptoms,
            'total_symptoms' => count($symptoms)
        ]);
    }

    // Proses diagnosa STEP BY STEP
    public function store(Request $request)
    {
        $request->validate([
            'patient_name' => 'nullable|string|max:100',
            'age' => 'nullable|integer|min:1|max:120',
            'gender' => 'nullable|in:male,female,other',
            'symptoms' => 'required|json',
            'answers' => 'required|json',
        ]);

        // Decode JSON data
        $selectedSymptoms = json_decode($request->symptoms, true);
        $allAnswers = json_decode($request->answers, true);
        
        if (!is_array($selectedSymptoms) || !is_array($allAnswers)) {
            return back()->withErrors(['error' => 'Data gejala tidak valid']);
        }

        // Proses inferensi dengan gejala yang dipilih (hanya yang "true")
        $diagnosisModel = new Diagnosis();
        $result = $diagnosisModel->inferDisease($selectedSymptoms);

        // Hitung statistik jawaban
        $stats = $this->calculateAnswerStats($allAnswers);

        // Simpan ke database dengan struktur baru
        $diagnosis = Diagnosis::create([
            'patient_name' => $request->patient_name,
            'age' => $request->age,
            'gender' => $request->gender,
            'symptoms' => $selectedSymptoms,
            'all_answers' => $allAnswers,
            'matched_rules' => $result['matched_rules'],
            'result_disease' => $result['disease_name'],
            'confidence_level' => $result['confidence'],
            'answer_stats' => $stats,
            'recommendation' => isset(Diagnosis::$diseases[$result['disease_code']]) 
                ? Diagnosis::$diseases[$result['disease_code']]['recommendation'] 
                : 'Konsultasikan dengan dokter spesialis mata.',
        ]);

        return redirect()->route('diagnosis.result', $diagnosis->id);
    }

    // Hitung statistik jawaban
    private function calculateAnswerStats($answers)
    {
        $yesCount = 0;
        $noCount = 0;
        
        foreach ($answers as $answer) {
            if ($answer === true) {
                $yesCount++;
            } elseif ($answer === false) {
                $noCount++;
            }
        }
        
        return [
            'yes' => $yesCount,
            'no' => $noCount,
            'total' => $yesCount + $noCount,
            'completion_percentage' => round((($yesCount + $noCount) / 30) * 100)
        ];
    }

    // Hasil diagnosa - Updated untuk step-by-step
    // Update method result() di ExpertSystemController.php
    public function result($id)
    {
        $diagnosis = Diagnosis::findOrFail($id);
        
        // Ambil informasi penyakit
        $diseaseInfo = [];
        foreach (Diagnosis::$diseases as $code => $disease) {
            if ($disease['name'] === $diagnosis->result_disease) {
                $diseaseInfo = $disease;
                $diseaseInfo['code'] = $code;
                break;
            }
        }
        
        // Ambil semua gejala dengan jawaban (untuk step-by-step display)
        $stepByStepAnswers = [];
        if (isset($diagnosis->all_answers) && is_array($diagnosis->all_answers)) {
            foreach ($diagnosis->all_answers as $code => $answer) {
                if (isset(Diagnosis::$symptoms[$code])) {
                    $stepByStepAnswers[] = [
                        'code' => $code,
                        'description' => Diagnosis::$symptoms[$code],
                        'answer' => $answer,
                        'answer_text' => $answer === true ? 'Ya' : 'Tidak'
                    ];
                }
            }
        } else {
            // Fallback untuk data lama
            foreach ($diagnosis->symptoms as $symptomCode) {
                if (isset(Diagnosis::$symptoms[$symptomCode])) {
                    $stepByStepAnswers[] = [
                        'code' => $symptomCode,
                        'description' => Diagnosis::$symptoms[$symptomCode],
                        'answer' => true,
                        'answer_text' => 'Ya'
                    ];
                }
            }
        }
        
        // Ambil gejala yang dipilih dengan deskripsi (hanya yang Ya)
        $selectedSymptoms = [];
        foreach ($diagnosis->symptoms as $symptomCode) {
            if (isset(Diagnosis::$symptoms[$symptomCode])) {
                $selectedSymptoms[] = [
                    'code' => $symptomCode,
                    'description' => Diagnosis::$symptoms[$symptomCode]
                ];
            }
        }

        // Ambil evaluation log dari matched_rules jika ada
        $evaluationLog = [];
        if (isset($diagnosis->matched_rules) && is_array($diagnosis->matched_rules)) {
            foreach ($diagnosis->matched_rules as $rule) {
                if (isset($rule['evaluation_order'])) {
                    $evaluationLog[] = $rule;
                }
            }
        }

        // SEND STATIC DATA TO VIEW
        $symptomsData = Diagnosis::$symptoms;
        $diseasesData = Diagnosis::$diseases;
        
        // Urutan evaluasi untuk display
        $evaluationOrder = [
            'P1' => 'Katarak',
            'P2' => 'Glaukoma Akut', 
            'P3' => 'Konjungtivitis',
            'P4' => 'Ablasio Retina',
            'P5' => 'Sindrom Mata Kering',
            'P6' => 'Degenerasi Makula'
        ];

        return view('diagnosis.result', compact(
            'diagnosis', 
            'diseaseInfo', 
            'selectedSymptoms',
            'stepByStepAnswers',
            'evaluationLog',
            'symptomsData',      // NEW
            'diseasesData',      // NEW
            'evaluationOrder'    // NEW
        ));
    }

    // Riwayat diagnosa
    public function history()
    {
        $diagnoses = Diagnosis::latest()->paginate(10);
        
        // Tambahkan statistik
        $stats = [
            'total' => $diagnoses->total(),
            'high_confidence' => $diagnoses->where('confidence_level', '>=', 80)->count(),
            'medium_confidence' => $diagnoses->whereBetween('confidence_level', [60, 79])->count(),
            'average_confidence' => $diagnoses->avg('confidence_level'),
            'total_patients' => $diagnoses->whereNotNull('patient_name')->count(),
            'today_diagnoses' => $diagnoses->filter(function($item) {
                return $item->created_at->isToday();
            })->count(),
        ];
        
        return view('diagnosis.index', compact('diagnoses', 'stats'));
    }
}