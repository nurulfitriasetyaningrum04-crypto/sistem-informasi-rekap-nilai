@extends('adminlte::page')

@section('title', 'Grafik Nilai Mahasiswa')

@section('css')
<style>
    :root {
        /* Menyesuaikan dengan konfigurasi AdminLTE Purple Anda */
        --primary-purple: #6f42c1;
        --secondary-purple: #a445b2;
        --accent-pink: #d41872;
        --bg-soft: #f4f6f9;
        --text-dark: #343a40;
    }

    .content-wrapper {
        background: var(--bg-soft);
    }

    /* HEADER STYLING */
    .page-title {
        font-weight: 800;
        color: var(--text-dark);
        letter-spacing: -0.5px;
        position: relative;
        display: inline-block;
    }

    .page-title::after {
        content: '';
        position: absolute;
        bottom: -5px;
        left: 0;
        width: 50px;
        height: 4px;
        background: var(--primary-purple);
        border-radius: 2px;
    }

    .page-subtitle {
        color: #6c757d;
        font-size: 1rem;
        margin-top: 10px;
    }

    /* STAT CARD STYLING (PURPLE THEME) */
    .stat-box {
        background: #ffffff;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        border: none;
        border-left: 5px solid transparent;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        height: 100%;
    }

    .stat-box:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 20px rgba(111, 66, 193, 0.15);
    }

    .stat-avg { border-left-color: var(--primary-purple); }
    .stat-max { border-left-color: #28a745; }
    .stat-min { border-left-color: #dc3545; }

    .stat-box h4 {
        font-size: 36px;
        font-weight: 800;
        margin: 0;
        line-height: 1.2;
    }

    .stat-box small {
        color: #adb5bd;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 1px;
        font-size: 12px;
        display: block;
        margin-top: 5px;
    }

    /* MAIN CARD STYLING */
    .card-chart {
        border: none;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        background: #ffffff;
        margin-top: 20px;
    }

    .card-chart .card-header {
        background: #ffffff;
        padding: 20px 25px;
        border-bottom: 1px solid #f1f1f1;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .card-chart .card-title {
        font-weight: 700;
        color: var(--text-dark);
        font-size: 1.2rem;
    }

    .btn-purple-gradient {
        background: linear-gradient(135deg, var(--primary-purple), var(--secondary-purple));
        color: #ffffff;
        border: none;
        padding: 10px 22px;
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 10px rgba(111, 66, 193, 0.2);
    }

    .btn-purple-gradient:hover {
        opacity: 0.9;
        transform: scale(1.02);
        color: #ffffff;
        box-shadow: 0 6px 15px rgba(111, 66, 193, 0.3);
    }

    /* CANVAS CONTAINER */
    .chart-wrapper {
        position: relative;
        height: 400px;
        width: 100%;
        padding: 15px;
    }

    /* EMPTY STATE */
    .empty-state {
        padding: 80px 20px;
        text-align: center;
    }

    .empty-state i {
        color: #dee2e6;
        margin-bottom: 20px;
    }
</style>
@stop

@section('content_header')
<div class="container-fluid pt-4">
    <h1 class="page-title">Grafik Nilai Akhir Mahasiswa</h1>
    <p class="page-subtitle">Menampilkan grafik perbandingan nilai akhir mahasiswa pada setiap mata kuliah berdasarkan data yang telah diinput oleh dosen.</p>
</div>
@stop

@section('content')

@php
    $dataCollection = collect($data ?? []);
    $avg = $dataCollection->count() ? round($dataCollection->avg(), 2) : 0;
    $max = $dataCollection->count() ? $dataCollection->max() : 0;
    $min = $dataCollection->count() ? $dataCollection->min() : 0;
@endphp

<div class="container-fluid">
    <!-- Statistik Cepat -->
    <div class="row">
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="stat-box stat-avg">
                <small>Rata-rata Nilai</small>
                <h4 style="color: var(--primary-purple)">{{ $avg }}</h4>
            </div>
        </div>
        <div class="col-lg-4 col-md-6 mb-4">
            <div class="stat-box stat-max">
                <small>Nilai Tertinggi</small>
                <h4 style="color: #28a745">{{ $max }}</h4>
            </div>
        </div>
        <div class="col-lg-4 col-md-12 mb-4">
            <div class="stat-box stat-min">
                <small>Nilai Terendah</small>
                <h4 style="color: #dc3545">{{ $min }}</h4>
            </div>
        </div>
    </div>

    <!-- Area Grafik -->
    <div class="card card-chart">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-chart-bar mr-2 text-purple"></i>Grafik Nilai Akhir Mahasiswa per Mata Kuliah</h3>
            <button onclick="downloadChart()" class="btn btn-purple-gradient">
                <i class="fas fa-file-image mr-2"></i> Ekspor Grafik
            </button>
        </div>

        <div class="card-body">
            @if(empty($labels) || count($labels) == 0)
                <div class="empty-state">
                    <i class="fas fa-inbox fa-4x mb-3"></i>
                    <h5 class="text-muted">Data Belum Tersedia</h5>
                    <p class="text-muted">Belum terdapat data nilai. Silakan masukkan data nilai terlebih dahulu.</p>
                </div>
            @else
                <div class="chart-wrapper">
                    <canvas id="grafikNilai"></canvas>
                </div>
            @endif
        </div>
    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const labels = @json($labels ?? []);
    const dataNilai = @json($data ?? []);
    
    if(labels && labels.length > 0) {
        const ctx = document.getElementById('grafikNilai').getContext('2d');

        // Gradasi warna ungu ke merah muda (Sesuai tema navbar-purple)
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, '#6f42c1'); // Purple
        gradient.addColorStop(1, '#d41872'); // Accent Pink

        const avgValue = dataNilai.length ? dataNilai.reduce((a,b) => a+b, 0) / dataNilai.length : 0;

        window.chartInstance = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [
                    {
                        label: 'Nilai Akhir',
                        data: dataNilai,
                        backgroundColor: gradient,
                        hoverBackgroundColor: '#5a32a3',
                        borderRadius: 8,
                        borderSkipped: false,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Rata-rata Nilai',
                        data: Array(labels.length).fill(avgValue),
                        type: 'line',
                        borderColor: '#ffc107', // Warna kuning sebagai pembeda
                        borderWidth: 3,
                        borderDash: [5, 5],
                        pointRadius: 0,
                        fill: false
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            usePointStyle: true,
                            padding: 25,
                            font: { size: 13, weight: '600', family: "'Source Sans Pro', sans-serif" }
                        }
                    },
                tooltip: {
                    backgroundColor: 'rgba(52, 58, 64, 0.95)',
                    padding: 15,
                    titleFont: {
                        size: 14,
                        weight: 'bold'
                    },
                    bodyFont: {
                        size: 14
                    },
                    displayColors: true,
                    boxPadding: 6,

                    callbacks: {
                        title: function(context) {
                            return context[0].label; // Nama mahasiswa
                        },
                        label: function(context) {
                            return 'Nilai Akhir : ' + context.raw;
                        }
                    }
                }
            },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        grid: { color: '#f8f9fa' },
                        ticks: { 
                            font: { weight: 'bold' },
                            color: '#6c757d'
                        }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { 
                            font: { weight: 'bold' },
                            color: '#6c757d'
                        }
                    }
                }
            }
        });
    }
});

function downloadChart() {
    if(window.chartInstance) {
        const link = document.createElement('a');
        link.download = 'grafik_nilai_akhir_mahasiswa.png';
        link.href = window.chartInstance.toBase64Image('image/png', 1);
        link.click();
    }
}
</script>
@stop