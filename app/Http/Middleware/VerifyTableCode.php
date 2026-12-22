<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyTableCode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $code = session('current_table_code') ?? $request->route('tableCode');

        if (! $code) {
            return redirect()->route('guest.reservation');
        }

        // validasi format kode
        if (! preg_match('/^TBL[A-Z0-9]{6}$/', $code)) {
            abort(403, 'Kode meja tidak valid.');
        }

        // ambil data meja langsung, bukan cuma exists()
        $table = \DB::table('tables')->where('code', $code)->first();

        if (! $table) {
            abort(403, 'Kode meja tidak terdaftar.');
        }

        // cek status meja
        if ($table->status !== 'available') {
            abort(403, 'Meja sedang tidak tersedia.');
        }

        // kalau kode valid tapi belum ada di session, set sekarang
        if (! session()->has('current_table_code')) {
            session(['current_table_code' => $code]);
        }

        return $next($request);
    }




}
