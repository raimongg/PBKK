@extends('layouts.app')

@section('title', 'Tentang Proyek | Latihan Laravel Pertemuan 13')

@section('content')
    <section class="page-intro">
        <p class="page-kicker">Latihan Passing Data ke View</p>
        <h1>Tentang Proyek Ini</h1>
        <p>
            Halaman ini menggunakan view <code>resources/views/about.blade.php</code> dan menerima
            variabel langsung dari route closure melalui parameter kedua fungsi <code>view()</code>.
        </p>
    </section>

    <section aria-labelledby="judul-info-aplikasi">
        <h2 id="judul-info-aplikasi">Informasi Lingkungan</h2>
        <div class="panel">
            <ul class="meta-list">
                @foreach ($appInfo as $label => $nilai)
                    <li class="meta-item">
                        <span class="meta-label">{{ $label }}</span>
                        <span class="meta-value">{{ $nilai }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    <section aria-labelledby="judul-ringkasan-materi">
        <h2 id="judul-ringkasan-materi">Konsep yang Dipraktikkan</h2>
        <div class="panel">
            @if (count($konsep) > 0)
                <ul class="meta-list">
                    @foreach ($konsep as $item)
                        <li class="meta-item">
                            <span class="meta-value">{{ $item['judul'] }}</span>
                            <span class="meta-label">{{ $item['keterangan'] }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p>Belum ada daftar konsep yang ditambahkan.</p>
            @endif
        </div>
    </section>
@endsection
