@extends('layouts.app')

@section('title', 'Riwayat Diagnosa - EyeCare AI')

@section('styles')
<style>
    .history-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 80px 0 40px;
        border-radius: 0 0 40px 40px;
        position: relative;
        overflow: hidden;
    }
    
    .history-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(45deg, var(--primary), var(--secondary));
    }
    
    .filter-card {
        border-radius: 20px;
        padding: 25px;
        background: white;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        margin-bottom: 30px;
    }
    
    .history-card {
        border-radius: 18px;
        padding: 25px;
        margin-bottom: 20px;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }
    
    .history-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
    
    .history-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 6px;
        height: 100%;
        background: linear-gradient(to bottom, var(--primary), var(--secondary));
    }
    
    .disease-badge {
        display: inline-flex;
        align-items: center;
        padding: 8px 15px;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
    }
    
    .confidence-badge {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: white;
        margin: 0 auto;
    }
    
    .empty-state {
        text-align: center;
        padding: 80px 20px;
    }
    
    .empty-state-icon {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(45deg, rgba(67, 97, 238, 0.1), rgba(114, 9, 183, 0.1));
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 30px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 40px;
    }
    
    .stat-item {
        background: white;
        border-radius: 16px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    .stat-item:hover {
        transform: translateY(-5px);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    }
    
    .stat-value {
        font-size: 42px;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 10px;
    }
    
    .chart-container {
        height: 300px;
        position: relative;
    }
    
    .pagination-custom .page-item.active .page-link {
        background: linear-gradient(45deg, var(--primary), var(--secondary));
        border-color: transparent;
        color: white;
    }
    
    .pagination-custom .page-link {
        border-radius: 10px;
        margin: 0 5px;
        border: 1px solid #e2e8f0;
        color: var(--dark);
        transition: all 0.3s ease;
    }
    
    .pagination-custom .page-link:hover {
        background: linear-gradient(45deg, rgba(67, 97, 238, 0.1), rgba(114, 9, 183, 0.1));
        border-color: var(--primary);
    }
</style>
@endsection

@section('content')
<!-- Header Section -->
<div class="history-header">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white rounded-3 p-3 shadow-sm me-4">
                        <i data-lucide="history" style="width: 32px; height: 32px;" class="text-primary"></i>
                    </div>
                    <div>
                        <h1 class="display-6 fw-bold mb-2 font-jakarta">Riwayat Diagnosa</h1>
                        <p class="text-white opacity-90 mb-0">Semua hasil diagnosa yang pernah dilakukan</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 text-lg-end">
                <a href="{{ route('diagnosis.create') }}" class="btn-gradient">
                    <i data-lucide="plus-circle" class="me-2"></i>Diagnosa Baru
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Stats Grid -->
<div class="container py-5">
    <div class="stats-grid">
        <div class="stat-item">
            <div class="stat-value text-primary">{{ $diagnoses->total() }}</div>
            <div class="text-muted">Total Diagnosa</div>
            <div class="small text-primary mt-2">
                <i data-lucide="trending-up" class="me-1"></i> {{ round($diagnoses->total() / 30) }} per hari
            </div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value text-success">{{ $diagnoses->where('confidence_level', '>=', 80)->count() }}</div>
            <div class="text-muted">Diagnosa Tinggi (>80%)</div>
            <div class="small text-success mt-2">
                <i data-lucide="check-circle" class="me-1"></i> Akurat
            </div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value text-warning">{{ $diagnoses->whereBetween('confidence_level', [60, 79])->count() }}</div>
            <div class="text-muted">Diagnosa Sedang (60-79%)</div>
            <div class="small text-warning mt-2">
                <i data-lucide="alert-triangle" class="me-1"></i> Perlu Konfirmasi
            </div>
        </div>
        
        <div class="stat-item">
            <div class="stat-value text-danger">{{ $diagnoses->where('confidence_level', '<', 60)->count() }}</div>
            <div class="text-muted">Diagnosa Rendah (<60%)</div>
            <div class="small text-danger mt-2">
                <i data-lucide="alert-circle" class="me-1"></i> Perlu Pemeriksaan
            </div>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="filter-card">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="fw-bold mb-0">
                    <i data-lucide="filter" class="me-2 text-primary"></i>Filter Riwayat
                </h5>
            </div>
            <div class="col-md-4">
                <input type="text" id="searchHistory" class="form-control form-control-custom" placeholder="Cari diagnosa...">
            </div>
        </div>
    </div>

    @if($diagnoses->isEmpty())
    <!-- Empty State -->
    <div class="glass-card empty-state">
        <div class="empty-state-icon">
            <i data-lucide="inbox" style="width: 60px; height: 60px;" class="text-primary"></i>
        </div>
        <h3 class="h4 fw-bold mb-3">Belum Ada Riwayat Diagnosa</h3>
        <p class="text-muted mb-4">Mulai diagnosa pertama Anda untuk melihat riwayat di sini</p>
        <a href="{{ route('diagnosis.create') }}" class="btn-gradient">
            <i data-lucide="play" class="me-2"></i>Mulai Diagnosa Pertama
        </a>
    </div>
    @else
    <!-- History List -->
    <div class="row" id="historyList">
        @foreach($diagnoses as $diagnosis)
        <div class="col-lg-6 mb-4">
            <div class="history-card bg-white">
                <div class="row align-items-center">
                    <div class="col-8">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 text-primary rounded p-2 me-3">
                                <i data-lucide="file-text" style="width: 20px; height: 20px;"></i>
                            </div>
                            <div>
                                <div class="fw-bold text-primary">{{ $diagnosis->result_disease }}</div>
                                <div class="small text-muted">
                                    {{ $diagnosis->created_at->format('d M Y, H:i') }}
                                </div>
                            </div>
                        </div>
                        
                        @if($diagnosis->patient_name)
                        <div class="d-flex align-items-center mb-2">
                            <i data-lucide="user" style="width: 16px; height: 16px;" class="text-muted me-2"></i>
                            <small class="text-muted">
                                {{ $diagnosis->patient_name }}
                                @if($diagnosis->age && $diagnosis->gender)
                                • {{ $diagnosis->age }} thn, 
                                @if($diagnosis->gender == 'male') Laki-laki
                                @elseif($diagnosis->gender == 'female') Perempuan
                                @else Lainnya @endif
                                @endif
                            </small>
                        </div>
                        @endif
                        
                        <div class="d-flex align-items-center">
                            <i data-lucide="list-check" style="width: 16px; height: 16px;" class="text-muted me-2"></i>
                            <small class="text-muted">{{ count($diagnosis->symptoms) }} gejala dipilih</small>
                        </div>
                    </div>
                    
                    <div class="col-4 text-end">
                        <div class="confidence-badge mb-3"
                             style="background: linear-gradient(45deg, 
                                 @if($diagnosis->confidence_level >= 80) #06d6a0, #118ab2
                                 @elseif($diagnosis->confidence_level >= 60) #ffd166, #ff9a5a
                                 @else #ef476f, #ff9a5a @endif)">
                            {{ $diagnosis->confidence_level }}%
                        </div>
                        
                        <a href="{{ route('diagnosis.result', $diagnosis->id) }}" 
                           class="btn btn-sm btn-outline-primary">
                            <i data-lucide="eye" class="me-1" style="width: 14px; height: 14px;"></i>Lihat
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-5">
        <nav aria-label="Page navigation">
            <ul class="pagination pagination-custom">
                {{ $diagnoses->links('pagination::bootstrap-5') }}
            </ul>
        </nav>
    </div>
    @endif

    <!-- Summary Chart -->
    @if(!$diagnoses->isEmpty())
    <div class="glass-card p-5 mt-5">
        <div class="d-flex align-items-center mb-4">
            <div class="bg-success bg-opacity-10 text-success rounded p-2 me-3">
                <i data-lucide="bar-chart-3" style="width: 24px; height: 24px;"></i>
            </div>
            <div>
                <h3 class="h5 fw-bold mb-1">Statistik Diagnosa</h3>
                <p class="text-muted small mb-0">Distribusi penyakit yang terdiagnosa</p>
            </div>
        </div>
        
        <div class="row">
            <div class="col-md-8">
                <div class="chart-container">
                    <canvas id="diseaseChart"></canvas>
                </div>
            </div>
            <div class="col-md-4">
                <div class="bg-light rounded-3 p-4">
                    <h6 class="fw-bold mb-3">Rata-rata Kepercayaan</h6>
                    <div class="display-5 fw-bold text-primary mb-2">
                        {{ number_format($diagnoses->avg('confidence_level'), 1) }}%
                    </div>
                    <div class="small text-muted mb-3">Akurasi rata-rata semua diagnosa</div>
                    
                    <div class="border-top pt-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Diagnosa Hari Ini</span>
                            <span class="fw-bold">
                                {{ $diagnoses->filter(function($item) {
                                        return $item->created_at->isToday();
                                    })->count() }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Pasien Terdaftar</span>
                            <span class="fw-bold">
                                {{ $diagnoses->whereNotNull('patient_name')->count() }}
                            </span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Gejala Rata-rata</span>
                            <span class="fw-bold">
                                {{ number_format($diagnoses->avg(function($item) {
                                    return count($item->symptoms);
                                }), 1) }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize icons
        lucide.createIcons();
        
        // Search functionality
        const searchInput = document.getElementById('searchHistory');
        const historyCards = document.querySelectorAll('.history-card');
        
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            historyCards.forEach(card => {
                const text = card.textContent.toLowerCase();
                const parent = card.closest('.col-lg-6');
                
                if (text.includes(searchTerm)) {
                    parent.style.display = 'block';
                } else {
                    parent.style.display = 'none';
                }
            });
        });
        
        // Initialize chart if exists
        const diseaseChart = document.getElementById('diseaseChart');
        if (diseaseChart) {
            // Prepare data for chart
            const diseases = {};
            @foreach($diagnoses as $diagnosis)
                const disease = '{{ $diagnosis->result_disease }}';
                if (!diseases[disease]) {
                    diseases[disease] = 0;
                }
                diseases[disease]++;
            @endforeach
            
            const ctx = diseaseChart.getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: Object.keys(diseases),
                    datasets: [{
                        data: Object.values(diseases),
                        backgroundColor: [
                            'rgba(67, 97, 238, 0.8)',
                            'rgba(239, 71, 111, 0.8)',
                            'rgba(6, 214, 160, 0.8)',
                            'rgba(255, 209, 102, 0.8)',
                            'rgba(23, 195, 178, 0.8)',
                            'rgba(108, 117, 125, 0.8)'
                        ],
                        borderColor: [
                            'rgba(67, 97, 238, 1)',
                            'rgba(239, 71, 111, 1)',
                            'rgba(6, 214, 160, 1)',
                            'rgba(255, 209, 102, 1)',
                            'rgba(23, 195, 178, 1)',
                            'rgba(108, 117, 125, 1)'
                        ],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                padding: 20,
                                usePointStyle: true,
                                font: {
                                    family: "'Inter', sans-serif"
                                }
                            }
                        }
                    },
                    cutout: '60%'
                }
            });
        }
        
        // Add animation to stats
        const statValues = document.querySelectorAll('.stat-value');
        statValues.forEach(stat => {
            const finalValue = parseInt(stat.textContent);
            let current = 0;
            const increment = finalValue / 30;
            
            const timer = setInterval(() => {
                current += increment;
                if (current >= finalValue) {
                    stat.textContent = finalValue;
                    clearInterval(timer);
                } else {
                    stat.textContent = Math.floor(current);
                }
            }, 30);
        });
    });
</script>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection