@extends('layouts.app')

@section('title', 'Pertemuan 11 - Data User (Admin)')
@section('heading', 'Data User (Halaman Khusus Admin)')

@section('content')
<section class="row">
    <!-- Bar Navigasi Khusus Role -->
    <div class="col-12 mb-3">
        <div class="card mb-0">
            <div class="card-body py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2">
                    <a href="/pertemuan-11/dashboard" class="btn btn-outline-primary">
                        <i class="bi bi-speedometer2 me-1"></i> Dashboard
                    </a>
                    <a href="/pertemuan-11/data-user" class="btn btn-primary">
                        <i class="bi bi-people-fill me-1"></i> Data User (Khusus Admin)
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="small text-muted">
                        Login sebagai: <strong>{{ Auth::user()->name }}</strong>
                        <span class="badge bg-success text-uppercase ms-1">{{ Auth::user()->role }}</span>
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

    <!-- Tabel Data User -->
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0"><i class="bi bi-table text-primary me-2"></i>Daftar Pengguna Terdaftar</h4>
                <span class="badge bg-light-success text-success">Middleware: auth & role:admin Passed</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $u)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td class="fw-bold">{{ $u->name }}</td>
                                    <td>{{ $u->email }}</td>
                                    <td>
                                        <span class="badge {{ $u->role === 'admin' ? 'bg-success' : 'bg-secondary' }} text-uppercase">
                                            {{ $u->role }}
                                        </span>
                                    </td>
                                    <td>{{ $u->created_at->format('d M Y, H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection