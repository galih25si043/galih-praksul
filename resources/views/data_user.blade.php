@extends('layouts.app')

@section('title', 'Data User - Khusus Admin')
@section('heading', 'Manajemen Data User (Khusus Admin)')

@section('content')
<section class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0"><i class="bi bi-people-fill text-primary me-2"></i>Daftar Akun Pengguna</h4>
                <span class="badge bg-light-success text-success">Middleware: auth & role:admin</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="60">No</th>
                                <th>Foto</th>
                                <th>Nama Lengkap</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Terdaftar Pada</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $index => $u)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <img src="{{ $u->avatar ? asset('storage/' . $u->avatar) : asset('template/assets/images/faces/1.jpg') }}"
                                             class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                                    </td>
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