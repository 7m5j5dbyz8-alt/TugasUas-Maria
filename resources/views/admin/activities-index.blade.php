@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">Kelola Kegiatan</h2>
                        <p class="text-muted mb-0">Tinjau, edit, dan tambahkan kegiatan kampus dari halaman khusus ini.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.create') }}" class="btn btn-primary">Tambah Kegiatan</a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Ringkasan</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success rounded-4 shadow-sm">{{ session('success') }}</div>
                @endif

                <div class="card shadow-sm rounded-4 border-0 overflow-hidden">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3">
                            <div>
                                <h5 class="mb-1">Daftar Kegiatan</h5>
                                <p class="text-muted mb-0">Semua kegiatan kampus yang sudah terdaftar.</p>
                            </div>
                            <span class="badge bg-secondary">{{ $activities->count() }} entri</span>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 60px;">No</th>
                                        <th>Judul</th>
                                        <th>Kategori</th>
                                        <th>Tanggal</th>
                                        <th>Lokasi</th>
                                        <th>Deskripsi</th>
                                        <th class="text-end">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($activities as $index => $activity)
                                        <tr>
                                            <td><strong>{{ $index + 1 }}</strong></td>
                                            <td>{{ $activity->judul }}</td>
                                            <td>{{ $activity->kategori }}</td>
                                            <td>{{ \Carbon\Carbon::parse($activity->tanggal)->translatedFormat('d M Y') }}</td>
                                            <td>{{ $activity->lokasi }}</td>
                                            <td>{{ Str::limit($activity->deskripsi, 80) }}</td>
                                            <td class="text-end">
                                                <button type="button" class="btn btn-sm btn-info icon-btn me-1" data-bs-toggle="modal" data-bs-target="#previewModal{{ $activity->id }}" title="Preview"><i class="bi bi-eye"></i></button>
                                                <a href="{{ route('admin.edit', $activity) }}" class="btn btn-sm btn-warning icon-btn me-1" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                <form action="{{ route('admin.destroy', $activity) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger icon-btn" onclick="return confirm('Hapus kegiatan ini?')" title="Hapus"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4">Belum ada kegiatan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @foreach($activities as $activity)
                    <div class="modal fade" id="previewModal{{ $activity->id }}" tabindex="-1" aria-labelledby="previewModalLabel{{ $activity->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg">
                            <div class="modal-content rounded-4 border-0 shadow-lg">
                                <div class="modal-header border-0">
                                    <div>
                                        <h5 class="modal-title" id="previewModalLabel{{ $activity->id }}">{{ $activity->judul }}</h5>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($activity->tanggal)->translatedFormat('d M Y') }} • {{ $activity->kategori }}</small>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body p-0">
                                    @if($activity->gambar)
                                        <img src="{{ asset('storage/' . $activity->gambar) }}" class="img-fluid w-100" alt="{{ $activity->judul }}" style="object-fit: cover; max-height: 420px;">
                                    @endif
                                    <div class="p-4">
                                        <p class="mb-2"><strong>Lokasi:</strong> {{ $activity->lokasi }}</p>
                                        <p class="mb-2"><strong>Deskripsi:</strong></p>
                                        <p>{{ $activity->deskripsi }}</p>
                                    </div>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </main>
    </div>
@endsection
