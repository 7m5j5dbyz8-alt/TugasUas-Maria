@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $mode === 'create' ? 'Tambah Berita' : 'Edit Berita' }}</h2>
                        <p class="text-muted mb-0">{{ $mode === 'create' ? 'Tambahkan berita kampus baru.' : 'Perbarui konten berita yang sudah ada.' }}</p>
                    </div>
                    <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Kembali ke Berita</a>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger rounded-4 shadow-sm">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <form action="{{ $mode === 'create' ? route('admin.news.store') : route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @if($mode === 'edit')
                                @method('PUT')
                            @endif

                            <div class="row g-3">
                                <div class="col-md-8">
                                    <label class="form-label">Judul</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $news->title) }}" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', optional($news->tanggal)->format('Y-m-d')) }}" required>
                                </div>
                            </div>

                            <div class="mb-3 mt-3">
                                <label class="form-label">Excerpt</label>
                                <input type="text" name="excerpt" class="form-control" value="{{ old('excerpt', $news->excerpt) }}">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Isi Berita</label>
                                <textarea name="body" class="form-control" rows="7">{{ old('body', $news->body) }}</textarea>
                            </div>

                            <div class="row g-3 align-items-end">
                                <div class="col-md-8">
                                    <label class="form-label">Gambar (opsional)</label>
                                    <input type="file" name="gambar" class="form-control">
                                </div>
                                @if($news->gambar)
                                    <div class="col-md-4">
                                        <div class="border rounded-4 overflow-hidden bg-white shadow-sm p-2">
                                            <img src="{{ asset('storage/' . $news->gambar) }}" alt="Gambar Berita" class="img-fluid rounded-4">
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button class="btn btn-primary">{{ $mode === 'create' ? 'Tambah' : 'Simpan Perubahan' }}</button>
                                <a href="{{ route('admin.news.index') }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
