
@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">Kelola Berita</h2>
                        <p class="text-muted mb-0">Tambahkan dan atur berita kampus yang ditampilkan ke publik.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.news.create') }}" class="btn btn-primary">+ Tambah Berita</a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Ringkasan</a>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success rounded-4 shadow-sm">{{ session('success') }}</div>
                @endif

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-primary">
                                <tr>
                                    <th style="width: 60px;">No</th>
                                    <th>Judul</th>
                                    <th>Tanggal</th>
                                    <th>Excerpt</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                @forelse($news as $index => $n)
                                    <tr>
                                        <td><strong>{{ $index + 1 }}</strong></td>
                                        <td>{{ $n->title }}</td>
                                        <td>{{ optional($n->tanggal)->format('d-m-Y') }}</td>
                                        <td>{{ Str::limit($n->excerpt ?? $n->body, 80) }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('news.show', $n) }}" target="_blank" class="btn btn-sm btn-info icon-btn me-1" title="Preview"><i class="bi bi-eye"></i></a>
                                            <a href="{{ route('admin.news.edit', $n) }}" class="btn btn-sm btn-warning icon-btn me-1" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                            <form action="{{ route('admin.news.destroy', $n) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger icon-btn" onclick="return confirm('Hapus berita ini?')" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">Belum ada berita.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
