@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row g-4 align-items-center mb-4">
            <div class="col-lg-8">
                <div class="position-relative overflow-hidden rounded-4 hero shadow" style="min-height: 420px; background-image: url('{{ asset('bg.jfif') }}');">
                    <div class="hero-overlay"></div>
                    <div class="position-relative h-100 d-flex flex-column justify-content-center p-4 p-lg-5">
                        <div class="hero-card bg-white rounded-4 p-4 p-md-5 shadow-sm border border-white border-opacity-10" style="backdrop-filter: blur(12px);">
                            <span class="badge bg-primary bg-opacity-95 text-white mb-3">Aplikasi Informasi Kampus</span>
                            <h1 class="fw-bold mb-3">Pembuatan Sistem Informasi untuk Universitas Negeri Manado</h1>
                            <p class="mb-4 text-secondary">Sistem informasi ini mengelola kegiatan akademik dan kemahasiswaan: seminar, workshop, lomba, pelatihan, dan pengumuman kampus untuk mendukung pelayanan informasi pada civitas UNIMA.</p>
                            <div class="d-flex flex-column flex-sm-row gap-2">
                                <a href="https://unima.ac.id/" target="_blank" class="btn btn-primary btn-lg">Situs Resmi</a>
                                <a href="https://www.google.com/maps/search/Jl.+Kampus+Unima+Tondano" target="_blank" class="btn btn-outline-secondary btn-lg">Lihat Lokasi</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <img src="{{ asset('bannerkampus.png') }}" alt="Banner Kampus UNIMA" class="img-fluid rounded-4 shadow-sm">
                </div>
            </div>
            <div class="col-lg-4">
                <div class="bg-white rounded-4 p-4 shadow-sm">
                    <h5 class="fw-bold">Tentang Universitas</h5>
                    <p class="small text-muted">Universitas Negeri Manado adalah salah satu Perguruan Tinggi Negeri yang berada di Tondano, Sulawesi Utara. Didirikan pada 22 September 1955.</p>
                    <ul class="list-unstyled small">
                        <li><strong>Alamat:</strong> Jl. Kampus Unima, Tondano, Kec. Tondano Sel., Kab. Minahasa, Sulawesi Utara 95618</li>
                        <li><strong>Telepon:</strong> (0431) 321847</li>
                        <li><strong>Provinsi:</strong> Sulawesi Utara</li>
                        <li><strong>Didirikan:</strong> 22 September 1955</li>
                    </ul>
                    <div class="mt-3">
                        <a href="https://unima.ac.id/" target="_blank" class="btn btn-primary btn-sm">Kunjungi Situs</a>
                    </div>
                </div>

                <div class="row g-3 mt-4">
                    <div class="col-md-6">
                        <div class="bg-primary bg-opacity-10 rounded-4 p-3 h-100">
                            <h6 class="mb-2 text-primary">Mahasiswa Aktif</h6>
                            <p class="display-6 fw-bold mb-1">12.450</p>
                            <p class="small text-muted mb-0">Menggambarkan jumlah mahasiswa yang sedang aktif belajar di seluruh fakultas.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-success bg-opacity-10 rounded-4 p-3 h-100">
                            <h6 class="mb-2 text-success">Fakultas & Program</h6>
                            <p class="display-6 fw-bold mb-1">8</p>
                            <p class="small text-muted mb-0">Fakultas unggulan UNIMA yang mendukung bidang pendidikan, seni, olahraga, dan sains.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-warning bg-opacity-10 rounded-4 p-3 h-100">
                            <h6 class="mb-2 text-warning">Tahun Berdiri</h6>
                            <p class="display-6 fw-bold mb-1">1955</p>
                            <p class="small text-muted mb-0">Lebih dari 65 tahun pengalaman dalam dunia pendidikan tinggi nasional.</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="bg-info bg-opacity-10 rounded-4 p-3 h-100">
                            <h6 class="mb-2 text-info">Kegiatan Bulanan</h6>
                            <p class="display-6 fw-bold mb-1">24+</p>
                            <p class="small text-muted mb-0">Rata-rata acara akademik dan kemahasiswaan setiap bulan.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <h4 class="section-title mb-3" id="kegiatan">Kegiatan & Agenda Kampus</h4>
                <div class="row g-3">
                    @forelse($activities as $activity)
                        <div class="col-md-6">
                            <div class="card news-card shadow-sm mb-2">
                                <div class="row g-0">
                                    <div class="col-5">
                                        @if($activity->gambar_url)
                                            <img src="{{ $activity->gambar_url }}" class="img-fluid h-100" alt="{{ $activity->judul }}" style="object-fit:cover; border-radius:10px 0 0 10px;">
                                        @else
                                            <img src="{{ route('uploads.show', ['path' => 'default.jfif']) }}" class="img-fluid h-100" alt="{{ $activity->judul }}" style="object-fit:cover; border-radius:10px 0 0 10px;">
                                        @endif
                                    </div>
                                    <div class="col-7">
                                        <div class="card-body d-flex flex-column h-100">
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->tanggal)->translatedFormat('d M Y') }} • {{ $activity->kategori }}</small>
                                            <h6 class="mt-1 fw-bold mb-1">{{ $activity->judul }}</h6>
                                            <p class="small text-muted mb-3">{{ Str::limit($activity->deskripsi, 100) }}</p>
                                            <div class="mt-auto">
                                                <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#previewModal{{ $activity->id }}">
                                                    Preview Kegiatan
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="previewModal{{ $activity->id }}" tabindex="-1" aria-labelledby="previewModalLabel{{ $activity->id }}" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content rounded-4 border-0 shadow-lg">
                                    <div class="modal-header border-0">
                                        <div>
                                            <h5 class="modal-title" id="previewModalLabel{{ $activity->id }}">{{ $activity->judul }}</h5>
                                            <small class="text-muted">{{ \Carbon\Carbon::parse($activity->tanggal)->translatedFormat('d M Y') }} • {{ $activity->kategori }} • {{ $activity->lokasi }}</small>
                                        </div>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body p-0">
                                        @if($activity->gambar_url)
                                            <img src="{{ $activity->gambar_url }}" class="img-fluid w-100" alt="{{ $activity->judul }}" style="object-fit: cover; max-height: 420px;">
                                        @else
                                            <img src="{{ route('uploads.show', ['path' => 'default.jfif']) }}" class="img-fluid w-100" alt="{{ $activity->judul }}" style="object-fit: cover; max-height: 420px;">
                                        @endif
                                        <div class="p-4">
                                            <p class="text-secondary mb-2"><strong>Lokasi:</strong> {{ $activity->lokasi }}</p>
                                            <p>{{ $activity->deskripsi }}</p>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-secondary text-center">Belum ada kegiatan yang tersedia.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="col-lg-4">
                <h5 class="section-title" id="berita">Berita Kampus</h5>
                <div class="list-group mt-2">
                    @if(isset($news) && $news->count())
                        @foreach($news as $n)
                            <a href="{{ route('news.show', $n) }}" class="list-group-item list-group-item-action">{{ Str::limit($n->title, 60) }}</a>
                        @endforeach
                    @else
                        <div class="list-group-item">Belum ada berita.</div>
                    @endif
                </div>

                <h5 class="section-title mt-4">Kontak & Informasi</h5>
                <ul class="list-unstyled small">
                    <li><strong>Alamat:</strong> Jl. Kampus Unima, Tondano</li>
                    <li><strong>Telp:</strong> (0431) 321847</li>
                    <li><strong>Email:</strong> info@unima.ac.id</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
