@extends('layouts.app')

@section('title', 'Pertemuan 11 - Authentication & Authorization')
@section('heading', 'Pertemuan 11: Authentication, Session & Middleware Role')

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
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="bi bi-key-fill text-primary me-2"></i>Login & Session (Authentication)</h4>
            </div>
            <div class="card-body">
                @guest
                    <form action="/pertemuan-11/login" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@gmail.com atau user@gmail.com" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="12345678" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                    <hr>
                    <small class="text-muted d-block"><strong>Akun Demo Seeder:</strong></small>
                    <small class="text-muted d-block">• Admin: <code>admin@gmail.com</code> | Pass: <code>12345678</code></small>
                    <small class="text-muted d-block">• User: <code>user@gmail.com</code> | Pass: <code>12345678</code></small>
                @else
                    <div class="alert alert-light-success color-success">
                        <h6 class="mb-1">Status: Sedang Login (Session Aktif)</h6>
                        <p class="mb-1"><strong>Nama:</strong> {{ Auth::user()->name }}</p>
                        <p class="mb-1"><strong>Email:</strong> {{ Auth::user()->email }}</p>
                        <p class="mb-0"><strong>Role:</strong> <span class="badge bg-primary text-uppercase">{{ Auth::user()->role }}</span></p>
                    </div>
                    <form action="/pertemuan-11/logout" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">Logout & Hapus Session</button>
                    </form>
                @endguest
            </div>
        </div>
    </div>

    <div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="bi bi-shield-lock-fill text-success me-2"></i>Uji Middleware & Role (Authorization)</h4>
            </div>
            <div class="card-body">
                <p>Klik tombol di bawah untuk menguji pembatasan hak akses berdasarkan <strong>Middleware <code>auth</code></strong> dan <strong><code>role</code></strong>:</p>
                
                <div class="d-grid gap-2 mb-3">
                    <a href="/pertemuan-11/halaman-admin" class="btn btn-outline-primary">
                        <i class="bi bi-person-badge me-1"></i> Akses Halaman Khusus ADMIN
                    </a>
                    <a href="/pertemuan-11/halaman-user" class="btn btn-outline-success">
                        <i class="bi bi-person me-1"></i> Akses Halaman Khusus USER
                    </a>
                </div>

                <div class="alert alert-light-secondary mb-0">
                    <small>
                        <strong>Cara Kerja:</strong><br>
                        1. Jika belum login, klik salah satu tombol akan otomatis diarahkan kembali oleh middleware <code>auth</code>.<br>
                        2. Jika login sebagai <strong>Admin</strong>, tombol Admin berhasil diakses sedangkan tombol User akan ditolak middleware <code>role:user</code> (begitu sebaliknya).
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title"><i class="bi bi-book-half text-info me-2"></i>Ringkasan Teori Pertemuan 11</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6>1. Authentication & Authorization</h6>
                        <p class="text-muted small"><strong>Authentication</strong> memverifikasi identitas user (login), sedangkan <strong>Authorization</strong> menentukan hak akses fitur setelah user terautentikasi.</p>
                    </div>
                    <div class="col-md-4">
                        <h6>2. Login & Session</h6>
                        <p class="text-muted small">Menggunakan <code>Auth::attempt()</code> untuk validasi kredensial, <code>$request->session()->regenerate()</code> untuk keamanan sesi, dan <code>Auth::logout()</code> untuk mengakhiri sesi.</p>
                    </div>
                    <div class="col-md-4">
                        <h6>3. Middleware & Role</h6>
                        <p class="text-muted small">Middleware <code>CheckRole</code> menyaring request HTTP sebelum masuk ke route tujuan berdasarkan kolom <code>role</code> pada tabel <code>users</code>.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
