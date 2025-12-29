@extends('layouts.app')

@section('title', 'Hasil Diagnosa Step-by-Step - EyeCare AI')

@section('styles')
<style>
    /* ... (styles tetap sama seperti sebelumnya) ... */
    
    .evaluation-step {
        background: white;
        border-radius: 15px;
        padding: 20px;
        margin-bottom: 15px;
        border-left: 6px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    
    .evaluation-step.passed {
        border-left-color: #06d6a0;
        background: linear-gradient(90deg, rgba(6, 214, 160, 0.05), transparent);
    }
    
    .evaluation-step.failed {
        border-left-color: #ef476f;
        background: linear-gradient(90deg, rgba(239, 71, 111, 0.05), transparent);
    }
    
    .evaluation-step.current {
        border-left-color: #4361ee;
        background: linear-gradient(90deg, rgba(67, 97, 238, 0.05), transparent);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .step-status {
        display: inline-flex;
        align-items: center;
        padding: 6px 15px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 10px;
    }
    
    .status-passed {
        background: rgba(6, 214, 160, 0.1);
        color: #06d6a0;
    }
    
    .status-failed {
        background: rgba(239, 71, 111, 0.1);
        color: #ef476f;
    }
    
    .status-current {
        background: rgba(67, 97, 238, 0.1);
        color: #4361ee;
    }
    
    .symptom-check {
        display: flex;
        align-items: center;
        margin-bottom: 5px;
        padding: 8px;
        border-radius: 8px;
        background: #f8f9fa;
    }
    
    .symptom-check.true {
        background: rgba(6, 214, 160, 0.1);
    }
    
    .symptom-check.false {
        background: rgba(239, 71, 111, 0.1);
    }
    
    .check-icon {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        flex-shrink: 0;
    }
    
    .check-icon.true {
        background: #06d6a0;
        color: white;
    }
    
    .check-icon.false {
        background: #ef476f;
        color: white;
    }
</style>
@endsection

@section('content')
<!-- ... (header dan bagian lain tetap sama) ... -->

<!-- Analysis Tab - UPDATE INI -->
<div class="tab-content" id="analysisTab">
    <div class="glass-card p-5">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-warning bg-opacity-10 text-warning rounded p-2 me-3">
                <i data-lucide="git-branch" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h3 class="h5 fw-bold mb-1">Analisis Sequential Evaluation</h3>
                <p class="text-muted small mb-0">Proses evaluasi langkah demi langkah sistem</p>
            </div>
        </div>
        
        <div class="alert alert-info mb-4">
            <div class="d-flex">
                <i data-lucide="info" class="me-3" style="width: 20px; height: 20px;"></i>
                <div>
                    <p class="mb-0">
                        <strong>Sequential Evaluation Logic:</strong> 
                        Sistem mengevaluasi P1 → P2 → P3 → P4 → P5 → P6 secara berurutan.
                        Jika <strong>SEMUA</strong> gejala suatu penyakit terpenuhi → diagnosis langsung ditentukan.
                        Jika ada gejala yang tidak terpenuhi → lanjut ke penyakit berikutnya.
                    </p>
                </div>
            </div>
        </div>
        
        <!-- Sequential Evaluation Steps -->
        <div class="mb-5">
            <h5 class="fw-bold mb-3">Langkah Evaluasi</h5>
            
            @php
                // Urutan evaluasi
                $evaluationOrder = [
                    'P1' => 'Katarak',
                    'P2' => 'Glaukoma Akut', 
                    'P3' => 'Konjungtivitis',
                    'P4' => 'Ablasio Retina',
                    'P5' => 'Sindrom Mata Kering',
                    'P6' => 'Degenerasi Makula'
                ];
                
                // Cari penyakit yang didiagnosa
                $diagnosedDisease = null;
                foreach ($evaluationLog as $log) {
                    if (isset($log['all_symptoms_true']) && $log['all_symptoms_true'] === true) {
                        $diagnosedDisease = $log['disease_name'];
                        break;
                    }
                }
            @endphp
            
            @foreach($evaluationOrder as $code => $name)
                @php
                    // Cari log untuk penyakit ini
                    $diseaseLog = null;
                    foreach ($evaluationLog as $log) {
                        if (isset($log['disease_name']) && $log['disease_name'] === $name) {
                            $diseaseLog = $log;
                            break;
                        }
                    }
                    
                    $isCurrent = $diagnosedDisease === $name;
                    $isPassed = $diseaseLog && isset($diseaseLog['all_symptoms_true']) && $diseaseLog['all_symptoms_true'] === true;
                    $isFailed = $diseaseLog && isset($diseaseLog['all_symptoms_true']) && $diseaseLog['all_symptoms_true'] === false;
                    
                    // Get disease info from diseasesData (dari controller)
                    $diseaseInfo = $diseasesData[$code] ?? [];
                    $symptoms = $diseaseInfo['symptoms'] ?? [];
                @endphp
                
                <div class="evaluation-step {{ $isCurrent ? 'current' : ($isPassed ? 'passed' : ($isFailed ? 'failed' : '')) }}">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <span class="step-status {{ $isCurrent ? 'status-current' : ($isPassed ? 'status-passed' : ($isFailed ? 'status-failed' : 'status-failed')) }}">
                                @if($isCurrent)
                                    <i data-lucide="check-circle" class="me-2" style="width: 14px; height: 14px;"></i>
                                    DIAGNOSA: {{ $name }}
                                @elseif($isPassed)
                                    <i data-lucide="check" class="me-2" style="width: 14px; height: 14px;"></i>
                                    LULUS: {{ $name }}
                                @else
                                    <i data-lucide="x" class="me-2" style="width: 14px; height: 14px;"></i>
                                    GAGAL: {{ $name }}
                                @endif
                            </span>
                            <h6 class="fw-bold mb-1 mt-2">{{ $name }}</h6>
                            <p class="text-muted small mb-2">{{ $diseaseInfo['description'] ?? '' }}</p>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold">
                                @if($diseaseLog && isset($diseaseLog['matched_count']))
                                    {{ $diseaseLog['matched_count'] }}/{{ count($symptoms) }} gejala
                                @else
                                    0/{{ count($symptoms) }} gejala
                                @endif
                            </div>
                            <div class="small text-muted">Gejala cocok</div>
                        </div>
                    </div>
                    
                    <!-- Symptoms Check -->
                    <div class="mb-3">
                        <div class="small text-muted mb-2">Pengecekan Gejala:</div>
                        @foreach($symptoms as $symptomCode)
                            @php
                                $isSymptomTrue = in_array($symptomCode, $diagnosis->symptoms ?? []);
                                $symptomDesc = Diagnosis::$symptoms[$symptomCode] ?? '';
                            @endphp
                            <div class="symptom-check {{ $isSymptomTrue ? 'true' : 'false' }}">
                                <div class="check-icon {{ $isSymptomTrue ? 'true' : 'false' }}">
                                    <i data-lucide="{{ $isSymptomTrue ? 'check' : 'x' }}" style="width: 14px; height: 14px;"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-medium">{{ $symptomCode }}</div>
                                    <div class="small text-muted">{{ $symptomDesc }}</div>
                                </div>
                                <div class="ms-3">
                                    <span class="badge {{ $isSymptomTrue ? 'bg-success' : 'bg-danger' }}">
                                        {{ $isSymptomTrue ? 'YA' : 'TIDAK' }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <!-- Evaluation Result -->
                    @if($isCurrent)
                        <div class="alert alert-success border-0">
                            <div class="d-flex">
                                <i data-lucide="check-circle" class="me-3 text-success"></i>
                                <div>
                                    <strong>Diagnosa Dipilih!</strong> Semua gejala {{ $name }} terpenuhi.
                                    Sistem berhenti evaluasi di sini.
                                </div>
                            </div>
                        </div>
                    @elseif($isFailed)
                        <div class="alert alert-light border">
                            <div class="d-flex">
                                <i data-lucide="arrow-right" class="me-3 text-muted"></i>
                                <div>
                                    <strong>Melanjutkan evaluasi...</strong> 
                                    Tidak semua gejala {{ $name }} terpenuhi.
                                    Sistem melanjutkan ke penyakit berikutnya.
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
        
        <!-- System Logic Explanation -->
        <div class="row">
            <div class="col-lg-6">
                <div class="bg-light rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Logika Sistem</h5>
                    <div class="timeline">
                        <div class="timeline-item">
                            <h6 class="fw-bold mb-1">1. Start Evaluasi</h6>
                            <p class="small text-muted mb-0">Mulai dari P1 (Katarak)</p>
                        </div>
                        <div class="timeline-item">
                            <h6 class="fw-bold mb-1">2. Cek Gejala</h6>
                            <p class="small text-muted mb-0">Cek apakah semua gejala penyakit true</p>
                        </div>
                        <div class="timeline-item">
                            <h6 class="fw-bold mb-1">3. Decision Point</h6>
                            <p class="small text-muted mb-0">Jika semua true → diagnosis, jika tidak → lanjut</p>
                        </div>
                        <div class="timeline-item">
                            <h6 class="fw-bold mb-1">4. Repeat</h6>
                            <p class="small text-muted mb-0">Ulangi untuk P2, P3, ..., P6</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <div class="bg-light rounded-3 p-4">
                    <h5 class="fw-bold mb-3">Statistik Evaluasi</h5>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Total Penyakit Dievaluasi</span>
                            <span class="fw-bold">{{ count($evaluationLog) }} dari 6</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Penyakit yang Lolos</span>
                            @php
                                $passedCount = 0;
                                foreach ($evaluationLog as $log) {
                                    if (isset($log['all_symptoms_true']) && $log['all_symptoms_true'] === true) {
                                        $passedCount++;
                                    }
                                }
                            @endphp
                            <span class="fw-bold text-success">{{ $passedCount }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Penyakit yang Gagal</span>
                            <span class="fw-bold text-danger">{{ count($evaluationLog) - $passedCount }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Urutan Evaluasi</span>
                            <span class="fw-bold">
                                @if($diagnosedDisease)
                                    Berhenti di {{ $diagnosedDisease }}
                                @else
                                    Selesai semua evaluasi
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ... (tab actions dan bagian lain tetap sama) ... -->

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // ... (script lainnya tetap sama) ...
        
        // Animate evaluation steps
        const evaluationSteps = document.querySelectorAll('.evaluation-step');
        evaluationSteps.forEach((step, index) => {
            step.style.opacity = '0';
            step.style.transform = 'translateX(-20px)';
            step.style.transition = 'all 0.5s ease';
            
            setTimeout(() => {
                step.style.opacity = '1';
                step.style.transform = 'translateX(0)';
            }, index * 300);
        });
    });
</script>
@endsection