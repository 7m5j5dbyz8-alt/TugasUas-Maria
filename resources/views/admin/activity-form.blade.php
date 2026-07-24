@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">{{ $mode === 'create' ? 'Tambah Kegiatan' : 'Edit Kegiatan' }}</h2>
                        <p class="text-muted mb-0">{{ $mode === 'create' ? 'Tambahkan kegiatan kampus baru.' : 'Perbarui informasi kegiatan yang sudah terdaftar.' }}</p>
                    </div>
                    <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-secondary">Kembali ke Kegiatan</a>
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
                        <form method="POST" action="{{ $mode === 'create' ? route('admin.store') : route('admin.update', $activity) }}" enctype="multipart/form-data">
                            @csrf
                            @if($mode === 'edit')
                                @method('PUT')
                            @endif

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Judul Kegiatan</label>
                                    <input type="text" name="judul" class="form-control" value="{{ old('judul', $activity->judul) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Kategori</label>
                                    <select name="kategori" class="form-select" required>
                                        @foreach(['Seminar','Workshop','Lomba','Pelatihan'] as $item)
                                            <option value="{{ $item }}" {{ old('kategori', $activity->kategori) === $item ? 'selected' : '' }}>{{ $item }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="row g-3 mt-3">
                                <div class="col-md-6">
                                    <label class="form-label">Tanggal Pelaksanaan</label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $activity->tanggal) }}" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Lokasi</label>
                                    <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $activity->lokasi) }}" required>
                                </div>
                            </div>

                            <div class="mb-3 mt-3">
                                <label class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="5" required>{{ old('deskripsi', $activity->deskripsi) }}</textarea>
                            </div>

                            <div class="row g-3 align-items-end">
                                <div class="col-md-8">
                                    <label class="form-label">Gambar (opsional)</label>
                                    <input type="file" name="gambar" class="form-control" accept="image/*">
                                </div>
                                @if($activity->gambar_url)
                                    <div class="col-md-4">
                                        <div class="border rounded-4 overflow-hidden bg-white shadow-sm p-2">
                                            <img src="{{ $activity->gambar_url }}" alt="Gambar Kegiatan" class="img-fluid rounded-4">
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <div class="d-flex flex-wrap gap-2 mt-4">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.activities.index') }}" class="btn btn-outline-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
