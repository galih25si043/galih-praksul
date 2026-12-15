@extends('layouts.app')

@section('title', 'Pertemuan 11 - Login Sistem')
@section('heading', 'Pertemuan 11: Login & Role Access Control')

@section('content')
<section class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-5">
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

        <div class="card shadow-sm">
            <div class="card-header text-center pb-0">
                <div class="mb-2">
                    <span class="badge bg-light-primary text-primary px-3 py-2">Authentication & Middleware</span>
                </div>
                <h4 class="card-title">Silakan Login ke Sistem</h4>
                <p class="text-muted small">Hak akses halaman akan menyesuaikan role akun Anda.</p>
            </div>
            <div class="card-body">
                <form action="/pertemuan-11/login" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Masukkan email..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password..." required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk (Login)
                    </button>
                </form>

                <hr class="my-4">
                <div class="bg-light p-3 rounded">
                    <small class="fw-bold d-block mb-1 text-dark">Akun Uji Coba Hak Akses:</small>
                    <small class="d-block text-muted">1. <strong>Admin</strong> (Akses Dashboard + Data User):<br><code>admin@gmail.com</code> | Pass: <code>12345678</code></small>
                    <small class="d-block text-muted mt-2">2. <strong>User</strong> (Hanya Akses Dashboard):<br><code>user@gmail.com</code> | Pass: <code>12345678</code></small>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection