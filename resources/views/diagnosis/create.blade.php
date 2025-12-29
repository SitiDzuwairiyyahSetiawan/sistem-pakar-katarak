@extends('layouts.app')

@section('title', 'Diagnosa Step-by-Step - EyeCare AI')

@section('styles')
<style>
    .diagnosis-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 60px 0 40px;
        border-radius: 0 0 40px 40px;
        position: relative;
        overflow: hidden;
        margin-bottom: 40px;
    }
    
    .diagnosis-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
    }
    
    .patient-info-card {
        background: white;
        border-radius: 20px;
        padding: 30px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }
    
    .info-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 15px;
    }
    
    .step-counter {
        font-size: 0.9rem;
        color: var(--primary);
        font-weight: 600;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .mobile-preview-btn {
        display: none;
    }
    
    @media (max-width: 768px) {
        .preview-panel {
            display: none !important;
        }
        
        .mobile-preview-btn {
            display: block;
            position: fixed;
            bottom: 100px;
            right: 20px;
            z-index: 1001;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }
        
        .mobile-preview-modal .modal-content {
            border-radius: 20px;
            padding: 20px;
        }
        
        .mobile-preview-modal .preview-item {
            padding: 12px 15px;
            margin-bottom: 8px;
        }
    }
    
    .completion-animation {
        text-align: center;
        padding: 40px 20px;
    }
    
    .completion-icon {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #06d6a0 0%, #118ab2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(6, 214, 160, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 20px rgba(6, 214, 160, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(6, 214, 160, 0); }
    }
</style>
@endsection

@section('content')
<!-- Header Section -->
<div class="diagnosis-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8 text-white">
                <h1 class="display-6 fw-bold mb-3 font-jakarta">
                    <i data-lucide="stethoscope" class="me-3"></i>
                    Diagnosa Step-by-Step
                </h1>
                <p class="lead opacity-90 mb-0">
                    Jawab setiap gejala dengan "Ya" atau "Tidak" untuk diagnosa yang akurat
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('home') }}" class="btn btn-outline-light">
                    <i data-lucide="arrow-left" class="me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row">
        <!-- Main Content - 8 Columns -->
        <div class="col-lg-8">
            <!-- Patient Information (Optional) -->
            <div class="patient-info-card" id="patientInfoSection">
                <div class="d-flex align-items-center mb-4">
                    <div class="info-icon bg-primary bg-opacity-10 text-primary">
                        <i data-lucide="user" style="width: 24px; height: 24px;"></i>
                    </div>
                    <div>
                        <h3 class="h5 fw-bold mb-1">Informasi Pasien (Opsional)</h3>
                        <p class="text-muted small mb-0">Isi data diri untuk hasil yang lebih personal</p>
                    </div>
                </div>
                
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Nama Pasien</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i data-lucide="user" style="width: 18px; height: 18px;"></i>
                            </span>
                            <input type="text" id="patientName" class="form-control" placeholder="Nama lengkap">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Usia</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i data-lucide="calendar" style="width: 18px; height: 18px;"></i>
                            </span>
                            <input type="number" id="patientAge" min="1" max="120" class="form-control" placeholder="Contoh: 25">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-medium">Jenis Kelamin</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">
                                <i data-lucide="venus-mars" style="width: 18px; height: 18px;"></i>
                            </span>
                            <select id="patientGender" class="form-select">
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="male">Laki-laki</option>
                                <option value="female">Perempuan</option>
                                <option value="other">Lainnya</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="text-end mt-4">
                    <button type="button" id="startDiagnosis" class="btn-gradient">
                        <i data-lucide="play" class="me-2"></i>Mulai Diagnosa
                    </button>
                </div>
            </div>

            <!-- Diagnosis Steps (Hidden Initially) -->
            <div id="diagnosisSteps" style="display: none;">
                <!-- Progress Bar -->
                <div class="step-progress">
                    <div class="step-progress-bar" id="stepProgressBar"></div>
                </div>
                
                <!-- Step Counter -->
                <div class="step-counter">
                    <i data-lucide="list-checks"></i>
                    <span id="currentStep">1</span> dari <span id="totalSteps">30</span> gejala
                </div>
                
                <!-- Symptom Card -->
                <div class="symptom-card" id="symptomCard">
                    <div class="symptom-number" id="symptomNumber">1</div>
                    
                    <div class="symptom-text text-center" id="symptomText">
                        Memuat gejala...
                    </div>
                    
                    <div class="row justify-content-center g-4">
                        <div class="col-md-5">
                            <button type="button" class="answer-btn answer-btn-yes w-100" data-answer="true">
                                <i data-lucide="check-circle" class="me-2"></i> YA
                            </button>
                        </div>
                        <div class="col-md-5">
                            <button type="button" class="answer-btn answer-btn-no w-100" data-answer="false">
                                <i data-lucide="x-circle" class="me-2"></i> TIDAK
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Step Indicator Dots -->
                <div class="step-indicator" id="stepIndicator">
                    <!-- Dots will be generated by JavaScript -->
                </div>
            </div>

            <!-- Completion Screen (Hidden Initially) -->
            <div id="completionScreen" style="display: none;">
                <div class="completion-card">
                    <div class="completion-icon">
                        <i data-lucide="check-circle" style="width: 60px; height: 60px;" class="text-white"></i>
                    </div>
                    
                    <h2 class="display-6 fw-bold mb-3">Diagnosa Selesai! 🎉</h2>
                    <p class="lead mb-4 opacity-90">
                        Terima kasih telah menjawab semua gejala. Sistem AI kami akan menganalisis jawaban Anda.
                    </p>
                    
                    <div class="row justify-content-center g-3 mb-4">
                        <div class="col-md-4">
                            <div class="bg-white bg-opacity-20 rounded-3 p-3">
                                <div class="h4 fw-bold mb-1" id="yesCount">0</div>
                                <div class="small">Jawaban "Ya"</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-white bg-opacity-20 rounded-3 p-3">
                                <div class="h4 fw-bold mb-1" id="noCount">0</div>
                                <div class="small">Jawaban "Tidak"</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="bg-white bg-opacity-20 rounded-3 p-3">
                                <div class="h4 fw-bold mb-1" id="totalAnswered">0</div>
                                <div class="small">Total Dijawab</div>
                            </div>
                        </div>
                    </div>
                    
                    <button type="button" id="processDiagnosis" class="btn btn-light btn-lg px-5">
                        <i data-lucide="cpu" class="me-2"></i>Proses Hasil Diagnosa
                    </button>
                </div>
            </div>
        </div>

        <!-- Preview Panel - 4 Columns -->
        <div class="col-lg-4">
            <div class="preview-panel" id="previewPanel">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="fw-bold mb-0">
                        <i data-lucide="list-todo" class="me-2"></i>Daftar Gejala
                    </h5>
                    <span class="badge bg-primary" id="previewCount">0/30</span>
                </div>
                
                <div id="previewList">
                    <!-- Preview items will be generated by JavaScript -->
                </div>
                
                <div class="text-center mt-4">
                    <small class="text-muted">
                        <i data-lucide="info" class="me-1"></i>
                        Klik untuk navigasi ke gejala tertentu
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Mobile Preview Button -->
<button type="button" class="mobile-preview-btn" id="mobilePreviewBtn">
    <i data-lucide="list-todo" style="width: 24px; height: 24px;"></i>
</button>

<!-- Mobile Preview Modal -->
<div class="modal fade mobile-preview-modal" id="mobilePreviewModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title fw-bold">
                    <i data-lucide="list-todo" class="me-2"></i>Daftar Gejala
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="mobilePreviewList">
                    <!-- Same content as preview panel -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Navigation Buttons -->
<div class="navigation-btns" id="navigationBtns" style="display: none;">
    <button type="button" id="prevBtn" class="btn btn-outline-primary">
        <i data-lucide="arrow-left" class="me-2"></i>Sebelumnya
    </button>
    <button type="button" id="nextBtn" class="btn btn-primary" disabled>
        Berikutnya <i data-lucide="arrow-right" class="ms-2"></i>
    </button>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="text-center">
        <div class="spinner-border text-primary mb-4" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h4 class="fw-bold mb-3">Menganalisis Diagnosa...</h4>
        <p class="text-muted">Sistem AI sedang memproses semua jawaban Anda</p>
        <div class="progress mt-4" style="height: 8px; width: 300px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 100%"></div>
        </div>
    </div>
</div>

<!-- Hidden Form for Submission -->
<form action="{{ route('diagnosis.store') }}" method="POST" id="diagnosisForm" style="display: none;">
    @csrf
    <input type="hidden" name="patient_name" id="formPatientName">
    <input type="hidden" name="age" id="formPatientAge">
    <input type="hidden" name="gender" id="formPatientGender">
    <input type="hidden" name="symptoms" id="formSymptoms">
    <input type="hidden" name="answers" id="formAnswers">
</form>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Symptoms data - 30 gejala
        const symptoms = [
            { code: 'G1', text: 'Warna benda terlihat makin pudar atau kekuningan secara perlahan' },
            { code: 'G2', text: 'Kesulitan melihat di ruangan gelap atau malam hari' },
            { code: 'G3', text: 'Cahaya terasa sangat menyilaukan dan mengganggu' },
            { code: 'G4', text: 'Pandangan menjadi kabur sedikit demi sedikit' },
            { code: 'G5', text: 'Muncul bercak putih/kekuningan di tengah mata' },
            { code: 'G6', text: 'Cahaya tampak dikelilingi lingkaran berwarna pelangi' },
            { code: 'G7', text: 'Mata terasa seperti ditekan dari dalam' },
            { code: 'G8', text: 'Muncul sakit kepala kuat yang terasa sampai ke belakang mata' },
            { code: 'G9', text: 'Rasa sakit pada bola mata muncul tiba-tiba' },
            { code: 'G10', text: 'Pandangan kabur disertai rasa mual atau muntah' },
            { code: 'G11', text: 'Air mata keluar lebih banyak tanpa alasan jelas' },
            { code: 'G12', text: 'Mata terasa mengganjal seperti ada pasir halus' },
            { code: 'G13', text: 'Bagian putih mata tampak memerah' },
            { code: 'G14', text: 'Mata mengeluarkan belek atau cairan lengket' },
            { code: 'G15', text: 'Mata terasa cepat silau dengan cahaya terang' },
            { code: 'G16', text: 'Tampak bintik-bintik kecil atau bayangan melayang' },
            { code: 'G17', text: 'Muncul kilatan cahaya singkat seperti cahaya kamera' },
            { code: 'G18', text: 'Garis lurus tampak berbelok-belok atau bergelombang' },
            { code: 'G19', text: 'Pandangan terasa kabur secara mendadak' },
            { code: 'G20', text: 'Muncul bayangan gelap seperti tirai menutupi pandangan' },
            { code: 'G21', text: 'Mata terasa berat dan mudah lelah' },
            { code: 'G22', text: 'Permukaan mata terasa perih dan mengganjal' },
            { code: 'G23', text: 'Air mata keluar terlalu banyak sebagai reaksi' },
            { code: 'G24', text: 'Cahaya terasa menyilaukan meski tidak terlalu terang' },
            { code: 'G25', text: 'Mata terasa panas, perih, atau seperti terbakar' },
            { code: 'G26', text: 'Warna objek terlihat tidak cerah dan tampak kusam' },
            { code: 'G27', text: 'Pusat penglihatan perlahan menjadi semakin buram' },
            { code: 'G28', text: 'Detail wajah orang terlihat kabur' },
            { code: 'G29', text: 'Garis pada benda terlihat bengkok atau tidak rata' },
            { code: 'G30', text: 'Bagian tengah pandangan tampak gelap atau berkabut' }
        ];
        
        // State variables
        let currentStep = 0;
        let answers = new Array(symptoms.length).fill(null);
        let patientInfo = {
            name: '',
            age: '',
            gender: ''
        };
        
        // DOM Elements
        const patientInfoSection = document.getElementById('patientInfoSection');
        const diagnosisSteps = document.getElementById('diagnosisSteps');
        const completionScreen = document.getElementById('completionScreen');
        const startDiagnosisBtn = document.getElementById('startDiagnosis');
        const prevBtn = document.getElementById('prevBtn');
        const nextBtn = document.getElementById('nextBtn');
        const processDiagnosisBtn = document.getElementById('processDiagnosis');
        const stepProgressBar = document.getElementById('stepProgressBar');
        const currentStepEl = document.getElementById('currentStep');
        const totalStepsEl = document.getElementById('totalSteps');
        const symptomNumber = document.getElementById('symptomNumber');
        const symptomText = document.getElementById('symptomText');
        const stepIndicator = document.getElementById('stepIndicator');
        const previewList = document.getElementById('previewList');
        const mobilePreviewList = document.getElementById('mobilePreviewList');
        const previewCount = document.getElementById('previewCount');
        const navigationBtns = document.getElementById('navigationBtns');
        const loadingOverlay = document.getElementById('loadingOverlay');
        const mobilePreviewBtn = document.getElementById('mobilePreviewBtn');
        const mobilePreviewModal = new bootstrap.Modal(document.getElementById('mobilePreviewModal'));
        const yesCountEl = document.getElementById('yesCount');
        const noCountEl = document.getElementById('noCount');
        const totalAnsweredEl = document.getElementById('totalAnswered');
        
        // Initialize
        totalStepsEl.textContent = symptoms.length;
        
        // Generate step indicator dots
        function generateStepIndicators() {
            stepIndicator.innerHTML = '';
            symptoms.forEach((_, index) => {
                const dot = document.createElement('div');
                dot.className = 'step-dot';
                dot.dataset.index = index;
                dot.addEventListener('click', () => goToStep(index));
                stepIndicator.appendChild(dot);
            });
            updateStepIndicators();
        }
        
        // Generate preview list
        function generatePreviewList() {
            previewList.innerHTML = '';
            mobilePreviewList.innerHTML = '';
            
            symptoms.forEach((symptom, index) => {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                if (index === currentStep) previewItem.classList.add('active');
                previewItem.dataset.index = index;
                
                const statusIndicator = document.createElement('div');
                statusIndicator.className = 'status-indicator';
                updatePreviewStatus(statusIndicator, index);
                
                const content = document.createElement('div');
                content.className = 'flex-grow-1';
                
                const code = document.createElement('div');
                code.className = 'small fw-bold';
                code.textContent = symptom.code;
                
                const text = document.createElement('div');
                text.className = 'small text-muted';
                text.textContent = symptom.text.length > 60 ? 
                    symptom.text.substring(0, 60) + '...' : symptom.text;
                
                content.appendChild(code);
                content.appendChild(text);
                
                previewItem.appendChild(statusIndicator);
                previewItem.appendChild(content);
                
                previewItem.addEventListener('click', () => {
                    goToStep(index);
                    if (window.innerWidth < 768) {
                        mobilePreviewModal.hide();
                    }
                });
                
                previewList.appendChild(previewItem.cloneNode(true));
                mobilePreviewList.appendChild(previewItem);
            });
            
            updatePreviewCount();
        }
        
        // Update preview item status
        function updatePreviewStatus(indicator, index) {
            indicator.className = 'status-indicator';
            if (answers[index] === true) {
                indicator.classList.add('status-yes');
            } else if (answers[index] === false) {
                indicator.classList.add('status-no');
            } else {
                indicator.classList.add('status-pending');
            }
        }
        
        // Update preview count
        function updatePreviewCount() {
            const answered = answers.filter(a => a !== null).length;
            previewCount.textContent = `${answered}/${symptoms.length}`;
        }
        
        // Update step indicators
        function updateStepIndicators() {
            const dots = stepIndicator.querySelectorAll('.step-dot');
            dots.forEach((dot, index) => {
                dot.classList.remove('active', 'answered-yes', 'answered-no');
                
                if (index === currentStep) {
                    dot.classList.add('active');
                }
                
                if (answers[index] === true) {
                    dot.classList.add('answered-yes');
                } else if (answers[index] === false) {
                    dot.classList.add('answered-no');
                }
            });
        }
        
        // Update progress bar
        function updateProgressBar() {
            const answered = answers.filter(a => a !== null).length;
            const progress = (answered / symptoms.length) * 100;
            stepProgressBar.style.width = `${progress}%`;
        }
        
        // Update current symptom
        function updateSymptom() {
            const symptom = symptoms[currentStep];
            symptomNumber.textContent = currentStep + 1;
            symptomText.textContent = symptom.text;
            currentStepEl.textContent = currentStep + 1;
            
            // Update navigation buttons
            prevBtn.disabled = currentStep === 0;
            nextBtn.disabled = answers[currentStep] === null;
            
            // Update preview items
            const previewItems = document.querySelectorAll('.preview-item');
            previewItems.forEach(item => item.classList.remove('active'));
            if (previewItems[currentStep]) {
                previewItems[currentStep].classList.add('active');
            }
            
            updateStepIndicators();
            updateProgressBar();
        }
        
        // Go to specific step
        function goToStep(step) {
            if (step >= 0 && step < symptoms.length) {
                currentStep = step;
                updateSymptom();
            }
        }
        
        // Answer current symptom
        function answerCurrentSymptom(answer) {
            answers[currentStep] = answer;
            
            // Update UI
            updateSymptom();
            updatePreviewCount();
            
            // Update preview status
            const indicators = document.querySelectorAll('.status-indicator');
            if (indicators[currentStep]) {
                updatePreviewStatus(indicators[currentStep], currentStep);
            }
            
            // Auto advance to next step if available
            if (currentStep < symptoms.length - 1 && answer !== null) {
                setTimeout(() => goToStep(currentStep + 1), 300);
            }
            
            // Check if all symptoms are answered
            checkCompletion();
        }
        
        // Check if all symptoms are answered
        function checkCompletion() {
            const allAnswered = answers.every(a => a !== null);
            if (allAnswered) {
                // Show completion screen after a delay
                setTimeout(() => {
                    diagnosisSteps.style.display = 'none';
                    navigationBtns.style.display = 'none';
                    completionScreen.style.display = 'block';
                    
                    // Update completion stats
                    const yesCount = answers.filter(a => a === true).length;
                    const noCount = answers.filter(a => a === false).length;
                    
                    yesCountEl.textContent = yesCount;
                    noCountEl.textContent = noCount;
                    totalAnsweredEl.textContent = yesCount + noCount;
                    
                    // Scroll to top
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }, 500);
            }
        }
        
        // Start diagnosis
        startDiagnosisBtn.addEventListener('click', function() {
            // Save patient info
            patientInfo.name = document.getElementById('patientName').value;
            patientInfo.age = document.getElementById('patientAge').value;
            patientInfo.gender = document.getElementById('patientGender').value;
            
            // Hide patient info, show diagnosis steps
            patientInfoSection.style.display = 'none';
            diagnosisSteps.style.display = 'block';
            navigationBtns.style.display = 'flex';
            mobilePreviewBtn.style.display = 'flex';
            
            // Initialize step indicators and preview list
            generateStepIndicators();
            generatePreviewList();
            updateSymptom();
        });
        
        // Previous button
        prevBtn.addEventListener('click', function() {
            if (currentStep > 0) {
                goToStep(currentStep - 1);
            }
        });
        
        // Next button
        nextBtn.addEventListener('click', function() {
            if (currentStep < symptoms.length - 1 && answers[currentStep] !== null) {
                goToStep(currentStep + 1);
            }
        });
        
        // Yes/No buttons
        document.querySelectorAll('.answer-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                const answer = this.dataset.answer === 'true';
                answerCurrentSymptom(answer);
                
                // Add click animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
            });
        });
        
        // Process diagnosis button
        processDiagnosisBtn.addEventListener('click', function() {
            loadingOverlay.classList.add('active');
            
            // Prepare data for submission
            const selectedSymptoms = [];
            const answerMap = {};
            
            symptoms.forEach((symptom, index) => {
                if (answers[index] === true) {
                    selectedSymptoms.push(symptom.code);
                }
                answerMap[symptom.code] = answers[index];
            });
            
            // Set form values
            document.getElementById('formPatientName').value = patientInfo.name;
            document.getElementById('formPatientAge').value = patientInfo.age;
            document.getElementById('formPatientGender').value = patientInfo.gender;
            document.getElementById('formSymptoms').value = JSON.stringify(selectedSymptoms);
            document.getElementById('formAnswers').value = JSON.stringify(answerMap);
            
            // Submit form after delay
            setTimeout(() => {
                document.getElementById('diagnosisForm').submit();
            }, 2000);
        });
        
        // Mobile preview button
        mobilePreviewBtn.addEventListener('click', function() {
            mobilePreviewModal.show();
        });
        
        // Keyboard navigation
        document.addEventListener('keydown', function(e) {
            if (diagnosisSteps.style.display !== 'none') {
                switch(e.key) {
                    case 'ArrowLeft':
                        if (currentStep > 0) {
                            goToStep(currentStep - 1);
                        }
                        break;
                    case 'ArrowRight':
                        if (currentStep < symptoms.length - 1 && answers[currentStep] !== null) {
                            goToStep(currentStep + 1);
                        }
                        break;
                    case 'y':
                    case 'Y':
                        answerCurrentSymptom(true);
                        break;
                    case 'n':
                    case 'N':
                        answerCurrentSymptom(false);
                        break;
                }
            }
        });
        
        // Initialize with first step
        generateStepIndicators();
        generatePreviewList();
    });
</script>
@endsection