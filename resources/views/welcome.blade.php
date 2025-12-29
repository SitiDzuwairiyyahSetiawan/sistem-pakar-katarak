@extends('layouts.app')

@section('title', 'EyeCare AI - Diagnosa Penyakit Mata Cerdas')

@section('styles')
<style>
    .hero-section {
        position: relative;
        padding: 100px 0;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        overflow: hidden;
        border-radius: 0 0 40px 40px;
    }
    
    .hero-section::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }
    
    .hero-content {
        position: relative;
        z-index: 2;
    }
    
    .hero-illustration {
        position: relative;
        animation: float 6s ease-in-out infinite;
    }
    
    .hero-illustration::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .feature-card {
        border-radius: 20px;
        padding: 30px;
        height: 100%;
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }
    
    .feature-card:hover .feature-icon {
        transform: scale(1.1) rotate(5deg);
    }
    
    .feature-icon {
        width: 70px;
        height: 70px;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 20px;
        transition: all 0.4s ease;
    }
    
    .disease-card {
        border-radius: 16px;
        padding: 25px;
        position: relative;
        overflow: hidden;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    
    .disease-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
    
    .disease-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(to bottom, var(--primary), var(--secondary));
    }
    
    .process-step {
        text-align: center;
        padding: 20px;
        position: relative;
    }
    
    .process-step::before {
        content: '';
        position: absolute;
        top: 40px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: linear-gradient(90deg, var(--primary), var(--secondary));
        z-index: 1;
    }
    
    .process-step:first-child::before,
    .process-step:last-child::before {
        display: none;
    }
    
    .step-number {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        font-weight: 700;
        margin: 0 auto 20px;
        position: relative;
        z-index: 2;
        border: 4px solid white;
        box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
    }
    
    .cta-section {
        background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
        padding: 80px 0;
        border-radius: 40px;
        margin-top: 80px;
        position: relative;
        overflow: hidden;
    }
    
    .cta-section::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 300px;
        height: 300px;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        opacity: 0.05;
        border-radius: 50%;
    }
    
    .cta-section::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: -30%;
        width: 400px;
        height: 400px;
        background: linear-gradient(45deg, var(--secondary), var(--primary));
        opacity: 0.05;
        border-radius: 50%;
    }
</style>
@endsection

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1 class="display-4 fw-bold text-white mb-4 font-jakarta">
                    Diagnosa Penyakit Mata dengan
                    <span class="d-block gradient-text">Kecerdasan Buatan</span>
                </h1>
                <p class="lead text-light mb-5 opacity-90">
                    Sistem pakar cerdas yang membantu identifikasi awal penyakit mata dengan akurasi tinggi menggunakan teknologi AI modern.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('diagnosis.create') }}" class="btn btn-light btn-lg px-5 py-3 fw-bold">
                        <i data-lucide="play" class="me-2"></i> Mulai Diagnosa
                    </a>
                    <a href="#features" class="btn btn-outline-light btn-lg px-5 py-3">
                        <i data-lucide="info" class="me-2"></i> Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center hero-illustration">
                <div class="position-relative">
                    <div class="bg-white rounded-3 p-5 d-inline-block shadow-lg">
                        <i data-lucide="eye" style="width: 120px; height: 120px;" class="text-primary"></i>
                    </div>
                    <div class="position-absolute top-0 end-0 bg-success rounded-circle p-3 shadow">
                        <i data-lucide="check-circle" style="width: 40px; height: 40px;" class="text-white"></i>
                    </div>
                    <div class="position-absolute bottom-0 start-0 bg-warning rounded-circle p-3 shadow">
                        <i data-lucide="zap" style="width: 40px; height: 40px;" class="text-white"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section id="features" class="py-5 mt-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill mb-3">
                <i data-lucide="sparkles" class="me-2"></i>Fitur Unggulan
            </span>
            <h2 class="display-5 fw-bold mb-4 font-jakarta">
                Mengapa Memilih <span class="gradient-text">EyeCare AI?</span>
            </h2>
            <p class="text-muted lead">Teknologi canggih untuk kesehatan mata yang lebih baik</p>
        </div>
        
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="glass-card feature-card">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary">
                        <i data-lucide="brain" style="width: 32px; height: 32px;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Forward Chaining AI</h4>
                    <p class="text-muted mb-0">
                        Menggunakan algoritma inferensi forward chaining dengan 30 aturan produksi untuk diagnosa yang akurat
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card feature-card">
                    <div class="feature-icon bg-success bg-opacity-10 text-success">
                        <i data-lucide="shield-check" style="width: 32px; height: 32px;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">6 Penyakit Mata</h4>
                    <p class="text-muted mb-0">
                        Mendiagnosa Katarak, Glaukoma, Konjungtivitis, Ablasio Retina, Mata Kering, dan Degenerasi Makula
                    </p>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="glass-card feature-card">
                    <div class="feature-icon bg-warning bg-opacity-10 text-warning">
                        <i data-lucide="activity" style="width: 32px; height: 32px;"></i>
                    </div>
                    <h4 class="fw-bold mb-3">Analisis Kepercayaan</h4>
                    <p class="text-muted mb-0">
                        Menghitung tingkat kepercayaan hasil diagnosa dengan persentase akurat berdasarkan gejala
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Diseases Section -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-success bg-opacity-10 text-success px-4 py-2 rounded-pill mb-3">
                <i data-lucide="heart-pulse" class="me-2"></i>Diagnosa Penyakit
            </span>
            <h2 class="display-5 fw-bold mb-4 font-jakarta">
                Penyakit Mata yang <span class="gradient-text">Didukung</span>
            </h2>
        </div>
        
        <div class="row g-4">
            @php
                $diseases = [
                    ['Katarak', 'Lensa mata keruh menyebabkan pandangan kabur', 'primary', 'eye'],
                    ['Glaukoma Akut', 'Tekanan mata tinggi yang merusak saraf optik', 'danger', 'alert-triangle'],
                    ['Konjungtivitis', 'Peradangan pada selaput konjungtiva mata', 'success', 'droplet'],
                    ['Ablasio Retina', 'Retina terlepas dari jaringan pendukungnya', 'warning', 'alert-octagon'],
                    ['Sindrom Mata Kering', 'Produksi air mata tidak mencukupi', 'info', 'wind'],
                    ['Degenerasi Makula', 'Kerusakan pada makula mata', 'secondary', 'target'],
                ];
            @endphp
            
            @foreach($diseases as $disease)
            <div class="col-lg-4 col-md-6">
                <div class="disease-card bg-white">
                    <div class="d-flex align-items-start mb-3">
                        <div class="bg-{{ $disease[2] }} bg-opacity-10 text-{{ $disease[2] }} rounded p-2 me-3">
                            <i data-lucide="{{ $disease[3] }}" style="width: 24px; height: 24px;"></i>
                        </div>
                        <div>
                            <h5 class="fw-bold mb-1">{{ $disease[0] }}</h5>
                            <p class="text-muted small mb-0">{{ $disease[1] }}</p>
                        </div>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-{{ $disease[2] }} bg-opacity-10 text-{{ $disease[2] }} px-3 py-1">
                            <i data-lucide="check" class="me-1" style="width: 14px; height: 14px;"></i> Terdiagnosa
                        </span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="badge bg-warning bg-opacity-10 text-warning px-4 py-2 rounded-pill mb-3">
                <i data-lucide="zap" class="me-2"></i>Cara Kerja
            </span>
            <h2 class="display-5 fw-bold mb-4 font-jakarta">
                Proses Diagnosa <span class="gradient-text">4 Langkah</span>
            </h2>
        </div>
        
        <div class="row">
            <div class="col-lg-3 col-md-6 process-step">
                <div class="step-number">
                    <span>1</span>
                </div>
                <div class="bg-white rounded-3 p-4 shadow-sm">
                    <i data-lucide="clipboard-list" style="width: 48px; height: 48px;" class="text-primary mb-3"></i>
                    <h5 class="fw-bold mb-2">Pilih Gejala</h5>
                    <p class="text-muted small mb-0">Pilih gejala yang dialami dari 30 gejala klinis</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 process-step">
                <div class="step-number">
                    <span>2</span>
                </div>
                <div class="bg-white rounded-3 p-4 shadow-sm">
                    <i data-lucide="cpu" style="width: 48px; height: 48px;" class="text-primary mb-3"></i>
                    <h5 class="fw-bold mb-2">Analisis AI</h5>
                    <p class="text-muted small mb-0">Sistem AI menganalisis gejala dengan forward chaining</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 process-step">
                <div class="step-number">
                    <span>3</span>
                </div>
                <div class="bg-white rounded-3 p-4 shadow-sm">
                    <i data-lucide="git-branch" style="width: 48px; height: 48px;" class="text-primary mb-3"></i>
                    <h5 class="fw-bold mb-2">Forward Chaining</h5>
                    <p class="text-muted small mb-0">Inferensi aturan produksi untuk menentukan penyakit</p>
                </div>
            </div>
            
            <div class="col-lg-3 col-md-6 process-step">
                <div class="step-number">
                    <span>4</span>
                </div>
                <div class="bg-white rounded-3 p-4 shadow-sm">
                    <i data-lucide="file-text" style="width: 48px; height: 48px;" class="text-primary mb-3"></i>
                    <h5 class="fw-bold mb-2">Hasil & Rekomendasi</h5>
                    <p class="text-muted small mb-0">Dapatkan diagnosa awal dan rekomendasi tindakan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="row justify-content-center text-center">
            <div class="col-lg-8 position-relative" style="z-index: 2;">
                <div class="bg-white rounded-3 p-5 shadow-lg">
                    <div class="mb-4">
                        <i data-lucide="brain" style="width: 80px; height: 80px;" class="text-primary mb-3"></i>
                        <h2 class="display-6 fw-bold mb-3 font-jakarta">
                            Siap Untuk Diagnosa?
                        </h2>
                        <p class="text-muted lead mb-4">
                            Mulai diagnosa sekarang dan dapatkan analisis awal penyakit mata Anda dalam hitungan menit
                        </p>
                        <a href="{{ route('diagnosis.create') }}" class="btn-gradient btn-lg px-5 py-3">
                            <i data-lucide="play" class="me-2"></i> Mulai Diagnosa Sekarang
                        </a>
                    </div>
                    
                    <div class="row mt-4 text-start">
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i data-lucide="clock" class="text-success me-2"></i>
                                <div>
                                    <div class="fw-bold">Cepat</div>
                                    <small class="text-muted">Hanya 2 menit</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i data-lucide="shield" class="text-primary me-2"></i>
                                <div>
                                    <div class="fw-bold">Aman</div>
                                    <small class="text-muted">Privasi terjamin</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="d-flex align-items-center">
                                <i data-lucide="help-circle" class="text-warning me-2"></i>
                                <div>
                                    <div class="fw-bold">Gratis</div>
                                    <small class="text-muted">Tidak dipungut biaya</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Initialize animations
    document.addEventListener('DOMContentLoaded', function() {
        // Animate numbers in stats
        const animateValue = (id, start, end, duration) => {
            if (start === end) return;
            const range = end - start;
            const increment = end > start ? 1 : -1;
            const stepTime = Math.abs(Math.floor(duration / range));
            const obj = document.getElementById(id);
            let current = start;
            
            const timer = setInterval(() => {
                current += increment;
                obj.textContent = current;
                if (current === end) {
                    clearInterval(timer);
                }
            }, stepTime);
        };

        // Initialize intersection observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -100px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                }
            });
        }, observerOptions);

        // Observe all cards for animation
        document.querySelectorAll('.glass-card, .disease-card, .process-step').forEach(card => {
            observer.observe(card);
        });
    });
</script>
@endsection