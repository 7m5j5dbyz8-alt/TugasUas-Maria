<aside class="admin-sidebar bg-white border-end shadow-sm">
    <div class="p-4">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center text-decoration-none mb-4">
            <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center me-3" style="width: 48px; height: 48px;">
                <i class="bi bi-speedometer2 fs-4"></i>
            </div>
            <div>
                <h5 class="mb-0">Admin Panel</h5>
                <small class="text-muted">Sistem Informasi Kampus</small>
            </div>
        </a>

        <nav class="nav flex-column gap-2 mb-4">
            <a href="{{ route('admin.dashboard') }}" class="nav-link rounded-3 px-3 py-2 {{ request()->routeIs('admin.dashboard') ? 'bg-primary bg-opacity-10 text-primary active' : 'text-dark' }}">Dashboard</a>
            <a href="{{ route('admin.activities.index') }}" class="nav-link rounded-3 px-3 py-2 {{ request()->routeIs('admin.activities.*') || request()->routeIs('admin.create') || request()->routeIs('admin.edit') ? 'bg-primary bg-opacity-10 text-primary active' : 'text-dark' }}">Kegiatan</a>
            <a href="{{ route('admin.news.index') }}" class="nav-link rounded-3 px-3 py-2 {{ request()->routeIs('admin.news.*') ? 'bg-primary bg-opacity-10 text-primary active' : 'text-dark' }}">Berita</a>
            <a href="{{ route('admin.users.index') }}" class="nav-link rounded-3 px-3 py-2 {{ request()->routeIs('admin.users.*') ? 'bg-primary bg-opacity-10 text-primary active' : 'text-dark' }}">Pengguna</a>
        </nav>

        <form action="{{ route('logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="nav-link rounded-3 px-3 py-2 btn btn-outline-danger text-start">Logout</button>
        </form>
    </div>
</aside>
