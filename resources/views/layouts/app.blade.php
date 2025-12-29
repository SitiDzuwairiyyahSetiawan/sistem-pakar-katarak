<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EyeCare AI - Sistem Pakar Diagnosa Penyakit Mata')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --success: #06d6a0;
            --warning: #ffd166;
            --danger: #ef476f;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --gray-light: #e9ecef;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            min-height: 100vh;
            color: var(--dark);
        }
        
        .font-jakarta {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        
        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border-radius: 10px;
        }
        
        /* Navigation */
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-weight: 700;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        /* Button Styles */
        .btn-gradient {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 28px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
            color: white;
        }
        
        /* STEP-BY-STEP SPECIFIC STYLES */
        .step-progress {
            height: 8px;
            background: #e2e8f0;
            border-radius: 4px;
            overflow: hidden;
            margin: 30px 0;
        }
        
        .step-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 4px;
            transition: width 0.5s ease;
        }
        
        .symptom-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            border: 2px solid white;
            transition: all 0.3s ease;
            min-height: 400px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .symptom-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
        }
        
        .answer-btn {
            padding: 20px 40px;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 15px;
            border: 3px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .answer-btn-yes {
            background: linear-gradient(135deg, #06d6a0 0%, #118ab2 100%);
            color: white;
        }
        
        .answer-btn-yes:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(6, 214, 160, 0.3);
        }
        
        .answer-btn-no {
            background: linear-gradient(135deg, #ef476f 0%, #ff9a5a 100%);
            color: white;
        }
        
        .answer-btn-no:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 30px rgba(239, 71, 111, 0.3);
        }
        
        .answer-btn:active {
            transform: translateY(1px);
        }
        
        .symptom-number {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            margin: 0 auto 30px;
            box-shadow: 0 8px 25px rgba(67, 97, 238, 0.3);
        }
        
        .symptom-text {
            font-size: 1.4rem;
            line-height: 1.6;
            margin-bottom: 40px;
            color: var(--dark);
            font-weight: 500;
        }
        
        .navigation-btns {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            background: white;
            padding: 15px 30px;
            border-radius: 50px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            display: flex;
            gap: 10px;
        }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 30px;
        }
        
        .step-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #e2e8f0;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .step-dot.active {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transform: scale(1.2);
        }
        
        .step-dot.answered-yes {
            background: #06d6a0;
        }
        
        .step-dot.answered-no {
            background: #ef476f;
        }
        
        .preview-panel {
            position: fixed;
            right: 30px;
            top: 120px;
            width: 300px;
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            z-index: 900;
            max-height: 70vh;
            overflow-y: auto;
        }
        
        .preview-item {
            padding: 10px 15px;
            margin-bottom: 8px;
            border-radius: 10px;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .preview-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .preview-item.active {
            background: linear-gradient(90deg, rgba(67, 97, 238, 0.1), rgba(114, 9, 183, 0.1));
            border-left: 4px solid var(--primary);
        }
        
        .status-indicator {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }
        
        .status-yes { background: #06d6a0; }
        .status-no { background: #ef476f; }
        .status-pending { background: #ffd166; }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .loading-overlay.active {
            opacity: 1;
            visibility: visible;
        }
        
        .completion-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @media (max-width: 768px) {
            .preview-panel {
                display: none;
            }
            
            .symptom-card {
                padding: 25px;
                min-height: 300px;
            }
            
            .symptom-text {
                font-size: 1.2rem;
            }
            
            .answer-btn {
                padding: 15px 30px;
                font-size: 1.1rem;
            }
            
            .navigation-btns {
                width: 90%;
                justify-content: center;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <i data-lucide="eye" class="me-2"></i>
                <span>EyeCare<span class="fw-bold">AI</span></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i data-lucide="menu"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i data-lucide="home" class="me-1"></i> Beranda
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->routeIs('diagnosis.create') ? 'active' : '' }}" href="{{ route('diagnosis.create') }}">
                            <i data-lucide="stethoscope" class="me-1"></i> Diagnosa
                        </a>
                    </li>
                    <li class="nav-item mx-1">
                        <a class="nav-link {{ request()->routeIs('diagnosis.history') ? 'active' : '' }}" href="{{ route('diagnosis.history') }}">
                            <i data-lucide="history" class="me-1"></i> Riwayat
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="py-5" style="padding-top: 100px;">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="d-flex align-items-center mb-3">
                        <i data-lucide="eye" class="me-2" style="width: 32px; height: 32px;"></i>
                        <h3 class="h4 mb-0 font-jakarta">EyeCare<span class="fw-bold">AI</span></h3>
                    </div>
                    <p class="text-light opacity-75 mb-0">
                        Sistem pakar cerdas untuk mendiagnosa penyakit mata dengan akurasi tinggi menggunakan teknologi AI.
                    </p>
                </div>
                <div class="col-lg-6">
                    <div class="bg-dark bg-opacity-25 rounded-3 p-4">
                        <h5 class="mb-3">
                            <i data-lucide="alert-triangle" class="me-2"></i> 
                            <span class="text-warning">Penting untuk Diingat</span>
                        </h5>
                        <p class="text-light opacity-75 small mb-0">
                            Hasil diagnosa ini bersifat prediksi awal berdasarkan sistem kecerdasan buatan. 
                            Selalu konsultasikan dengan dokter spesialis mata untuk pemeriksaan dan penanganan yang tepat.
                        </p>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4 pt-4 border-top border-dark">
                <p class="mb-0 text-light opacity-75">
                    © 2024 EyeCare AI - Sistem Pakar Diagnosa Penyakit Mata. All rights reserved.
                </p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
        
        // Dynamic navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(255, 255, 255, 0.98)';
                navbar.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.08)';
            } else {
                navbar.style.background = 'rgba(255, 255, 255, 0.95)';
                navbar.style.boxShadow = '0 4px 30px rgba(0, 0, 0, 0.05)';
            }
        });
    </script>
    
    @yield('scripts')
</body>
</html>