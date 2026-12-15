<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string$role): Response
    {
        if (!Auth::check()) {
            return redirect('/pertemuan-11')->with('error', 'Silakan login terlebih dahulu untuk mengakses halaman tersebut.');
        }

        if (Auth::user()->role !== $role) {
            return redirect('/')->with('error', 'Akses Ditolak (403)! Halaman Data User hanya dapat diakses oleh role ADMIN.');
        }

        return $next($request);
    }
}