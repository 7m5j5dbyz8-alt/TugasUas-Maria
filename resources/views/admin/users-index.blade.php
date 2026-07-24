@extends('layouts.app')

@section('content')
    <div class="admin-dashboard d-flex min-vh-100 bg-light">
        @include('admin.partials.sidebar')

        <main class="flex-fill p-4">
            <div class="d-flex flex-column gap-4">
                <div class="admin-topbar bg-white rounded-4 shadow-sm p-4 d-flex flex-column flex-lg-row justify-content-between align-items-start align-items-lg-center gap-3">
                    <div>
                        <h2 class="fw-bold mb-1">Kelola Pengguna</h2>
                        <p class="text-muted mb-0">Lihat akun pengguna yang ada dan pantau daftar pengguna sistem.</p>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Ringkasan</a>
                    </div>
                </div>

                <div class="card shadow-sm rounded-4 border-0 overflow-hidden">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div>
                                <h5 class="mb-1">Pengguna Terdaftar</h5>
                                <p class="text-muted mb-0">Daftar akun pengguna dalam sistem.</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-secondary">{{ $users->count() }} pengguna</span>
                                <a href="{{ route('admin.users.create') }}" class="btn btn-primary btn-sm">Tambah Pengguna</a>
                            </div>
                        </div>

                        @if($users->isEmpty())
                            <div class="text-center text-muted py-5">Belum ada pengguna terdaftar.</div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 60px;">No</th>
                                            <th>Username</th>
                                            <th>Role</th>
                                            <th>Tanggal Dibuat</th>
                                            <th class="text-end">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $index => $user)
                                            <tr>
                                                <td><strong>{{ $index + 1 }}</strong></td>
                                                <td>{{ $user->username }}</td>
                                                <td>{{ ucfirst($user->role ?? 'admin') }}</td>
                                                <td>{{ optional($user->created_at)->format('d M Y') }}</td>
                                                <td class="text-end">
                                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-warning icon-btn me-1" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger icon-btn" onclick="return confirm('Hapus pengguna ini?')" title="Hapus"><i class="bi bi-trash"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
