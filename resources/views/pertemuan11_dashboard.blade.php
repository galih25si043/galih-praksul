@extends('layouts.app')

@section('title', 'Pertemuan 11 - Dashboard Role')
@section('heading', 'Dashboard Sistem (Pertemuan 11)')

@section('content')
<section class="row">
    <div class="col-12">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-shield-exclamation me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>

    <!-- Bar Navigasi Khusus Role -->
    <div class="col-12 mb-3">
        <div class="card mb-0">
            <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <a href="/pertemuan-11/dashboard" class="btn btn-primary">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>

                    @if (Auth::user()->role === 'admin')
                        <a href="/pertemuan-11/data-user" class="btn btn-outline-primary">
                            <i class="bi bi-people-fill me-1"></i> Data User (Khusus Admin)
                        </a>
                    @endif
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted">
                        Login sebagai: <strong>{{ Auth::user()->name }}</strong>
                        <span class="badge {{ Auth::user()->role === 'admin' ? 'bg-success' : 'bg-secondary' }} text-uppercase ms-1">{{ Auth::user()->role }}</span>
                    </span>
                    <form action="/pertemuan-11/logout" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="bi bi-box-arrow-right me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Konten Utama Dashboard -->
    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-4 d-flex justify-content-start">
                        <div class="stats-icon purple mb-2">
                            <i class="iconly-boldShow"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <h6 class="text-muted font-semibold">Status Session</h6>
                        <h6 class="font-extrabold mb-0 text-success">Aktif (Terautentikasi)</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-4 d-flex justify-content-start">
                        <div class="stats-icon blue mb-2">
                            <i class="iconly-boldProfile"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <h6 class="text-muted font-semibold">Role Pengguna</h6>
                        <h6 class="font-extrabold mb-0 text-uppercase">{{ Auth::user()->role }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="card">
            <div class="card-body px-4 py-4-5">
                <div class="row">
                    <div class="col-4 d-flex justify-content-start">
                        <div class="stats-icon green mb-2">
                            <i class="iconly-boldBookmark"></i>
                        </div>
                    </div>
                    <div class="col-8">
                        <h6 class="text-muted font-semibold">Hak Akses Menu</h6>
                        <h6 class="font-extrabold mb-0">{{ Auth::user()->role === 'admin' ? 'Dashboard & Data User' : 'Hanya Dashboard' }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Ringkasan Hak Akses Halaman</h4>
            </div>
            <div class="card-body">
                @if (Auth::user()->role === 'admin')
                    <div class="alert alert-light-success color-success mb-0">
                        <h6 class="alert-heading">Akses Penuh (Administrator)</h6>
                        <p class="mb-0">Karena Anda login menggunakan role <strong>ADMIN</strong>, tombol menu <strong>Data User</strong> muncul di bagian atas dan Anda diizinkan membuka halaman manajemen data user.</p>
                    </div>
                @else
                    <div class="alert alert-light-warning color-warning mb-0">
                        <h6 class="alert-heading">Akses Terbatas (User Biasa)</h6>
                        <p class="mb-2">Karena Anda login menggunakan role <strong>USER</strong>, Anda hanya memiliki akses ke halaman <strong>Dashboard</strong> ini. Menu <strong>Data User</strong> disembunyikan.</p>
                        <small>Ingin menguji proteksi Middleware? Coba klik tautan paksa ini: <a href="/pertemuan-11/data-user" class="fw-bold text-danger underline">/pertemuan-11/data-user</a> — sistem akan otomatis menolak akses Anda.</small>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection