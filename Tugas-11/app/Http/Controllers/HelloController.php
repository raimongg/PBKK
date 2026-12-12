<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HelloController extends Controller
{
    /**
     * Menampilkan halaman utama Hello World.
     */
    public function index(): View
    {
        return view('hello');
    }

    /**
     * Menampilkan halaman tentang dengan data lingkungan dan ringkasan konsep.
     */
    public function about(): View
    {
        $appInfo = [
            'Framework' => 'Laravel ' . app()->version(),
            'Versi PHP' => PHP_VERSION,
            'Lingkungan' => app()->environment(),
            'File Rute' => 'routes/web.php',
            'Controller' => 'App\Http\Controllers\HelloController',
        ];

        $konsep = [
            [
                'judul' => 'Basic Routing',
                'keterangan' => 'Mendefinisikan URL dengan Route::get() dan named route.',
            ],
            [
                'judul' => 'Controller Action',
                'keterangan' => 'Mengarahkan rute ke method index(), about(), dan greet() pada HelloController.',
            ],
            [
                'judul' => 'Blade Layouting',
                'keterangan' => 'Menggunakan @extends, @section, dan @yield pada layouts/app.blade.php.',
            ],
            [
                'judul' => 'Passing Data & Parameter',
                'keterangan' => 'Mengirim array ke view serta membaca parameter /sapa/{nama?} atau query ?nama=...',
            ],
        ];

        return view('about', [
            'appInfo' => $appInfo,
            'konsep' => $konsep,
        ]);
    }

    /**
     * Menampilkan halaman sapaan berdasarkan parameter URL atau query string.
     */
    public function greet(Request $request, ?string $nama = null): View
    {
        $queryNama = $request->query('nama');
        $sumberNama = $nama ?? $queryNama;
        $trimmed = is_string($sumberNama) ? trim($sumberNama) : '';

        $pesanKosong = $request->has('nama') && $trimmed === '';
        $namaTampil = $trimmed !== '' ? $trimmed : 'Mahasiswa';

        return view('greet', [
            'nama' => $namaTampil,
            'inputNama' => $trimmed,
            'pesanKosong' => $pesanKosong,
        ]);
    }
}
