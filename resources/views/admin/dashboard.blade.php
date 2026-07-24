@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">Dashboard Admin</h2>
                        <p class="text-muted mb-0">Ringkasan administrasi kegiatan, berita, dan pengguna. Gunakan menu sidebar untuk masuk ke halaman terpisah.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.activities.index') }}" class="btn btn-primary">Kelola Kegiatan</a>
                        <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Kelola Berita</a>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Kelola Pengguna</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success rounded-4 shadow-sm">{{ session('success') }}</div>
                @endif

                <div class="row g-3">
                    <div class="col-md-6 col-xl-3">
                        <div class="card shadow-sm rounded-4 border-0 h-100">
                            <div class="card-body">
                                <small class="text-uppercase text-muted">Total Kegiatan</small>
                                <h3 class="mt-3 mb-0">{{ $totalActivities }}</h3>
                                <p class="text-muted mb-0">Semua kegiatan yang terdaftar di sistem.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card shadow-sm rounded-4 border-0 h-100">
                            <div class="card-body">
                                <small class="text-uppercase text-muted">Total Berita</small>
                                <h3 class="mt-3 mb-0">{{ $totalNews }}</h3>
                                <p class="text-muted mb-0">Berita terbaru dan konten publik.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card shadow-sm rounded-4 border-0 h-100">
                            <div class="card-body">
                                <small class="text-uppercase text-muted">Kegiatan Mendatang</small>
                                <h3 class="mt-3 mb-0">{{ $upcomingActivities }}</h3>
                                <p class="text-muted mb-0">Kegiatan yang belum berlalu berdasarkan tanggal.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-3">
                        <div class="card shadow-sm rounded-4 border-0 h-100">
                            <div class="card-body">
                                <small class="text-uppercase text-muted">Berita Terbaru</small>
                                <h3 class="mt-3 mb-0">{{ $news->count() }}</h3>
                                <p class="text-muted mb-0">5 berita terakhir yang ditampilkan untuk review cepat.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-7">
                        <div class="card rounded-4 shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="mb-1">Grafik Kegiatan Bulanan</h5>
                                        <small class="text-muted">Perbandingan jumlah kegiatan per bulan.</small>
                                    </div>
                                    <span class="badge bg-primary align-self-start">Data Real-time</span>
                                </div>
                                <div>
                                    <canvas id="monthlyActivityChart" height="220"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="card rounded-4 shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <div>
                                        <h5 class="mb-1">Kategori Kegiatan</h5>
                                        <small class="text-muted">Jumlah kegiatan menurut kategori.</small>
                                    </div>
                                    <span class="badge bg-info text-dark align-self-start">Ringkasan</span>
                                </div>
                                <div>
                                    <canvas id="categoryChart" height="220"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-12">
                        <div class="card rounded-4 shadow-sm border-0 h-100">
                            <div class="card-body">
                                <h5 class="mb-1">Ringkasan Dashboard</h5>
                                <p class="text-muted mb-0">Gunakan menu sidebar untuk mengelola Kegiatan, Berita, dan Pengguna secara terpisah.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <footer class="py-3 text-center text-muted border-top mt-4">
                    <small>&copy; {{ date('Y') }} Universitas Negeri Manado. Dashboard admin sistem informasi kampus.</small>
                </footer>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const categoryChartCtx = document.getElementById('categoryChart');
            const monthlyChartCtx = document.getElementById('monthlyActivityChart');

            if (categoryChartCtx) {
                new Chart(categoryChartCtx, {
                    type: 'doughnut',
                    data: {
                        labels: @json($activeCategories),
                        datasets: [{
                            data: @json($categoryChartData),
                            backgroundColor: ['#0d6efd','#6610f2','#198754','#fd7e14'],
                            borderWidth: 0,
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { position: 'bottom', labels: { boxWidth: 12, padding: 16 } }
                        },
                        maintainAspectRatio: false,
                    }
                });
            }

            if (monthlyChartCtx) {
                new Chart(monthlyChartCtx, {
                    type: 'line',
                    data: {
                        labels: @json($monthlyLabels),
                        datasets: [{
                            label: 'Kegiatan',
                            data: @json($monthlyTotals),
                            borderColor: '#0d6efd',
                            backgroundColor: 'rgba(13,110,253,0.14)',
                            fill: true,
                            tension: 0.28,
                            pointRadius: 4,
                            pointBackgroundColor: '#0d6efd'
                        }]
                    },
                    options: {
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: {
                                grid: { display: false },
                                ticks: { color: '#6c757d' }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: { color: '#6c757d', stepSize: 1 }
                            }
                        },
                        maintainAspectRatio: false,
                    }
                });
            }
        });
    </script>
@endsection
