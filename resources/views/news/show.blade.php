@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow-sm border-0 rounded-4 overflow-hidden">
                    @if($news->gambar)
                        <img src="{{ asset('storage/' . $news->gambar) }}" class="img-fluid w-100" alt="{{ $news->title }}" style="object-fit: cover; height: 360px;">
                    @endif
                    <div class="card-body p-5">
                        <p class="text-muted small mb-2">{{ optional($news->tanggal)->format('d M Y') }}</p>
                        <h1 class="fw-bold mb-3">{{ $news->title }}</h1>
                        @if($news->excerpt)
                            <p class="lead text-secondary">{{ $news->excerpt }}</p>
                        @endif
                        <div class="mb-4 text-muted">{!! nl2br(e($news->body ?: 'Tidak ada detail berita.')) !!}</div>
                        <a href="{{ route('home') }}" class="btn btn-outline-secondary">Kembali ke Beranda</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
