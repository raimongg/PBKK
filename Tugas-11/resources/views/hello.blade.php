@extends('layouts.app')

@section('title', 'Hello World | Latihan Laravel Pertemuan 13')

@section('content')
    <section class="page-intro">
        <p class="page-kicker">Pertemuan 13: Routing dan Blade View</p>
        <h1>Hello, World!</h1>
        <p>
            Halaman ini ditampilkan dari file view <code>resources/views/hello.blade.php</code>
            melalui rute <code>GET /</code> di <code>routes/web.php</code>.
        </p>
    </section>

    <section aria-labelledby="judul-daftar-rute">
        <h2 id="judul-daftar-rute">Daftar Rute Latihan</h2>
        <p>Setiap rute di bawah ini mempraktikkan cara kerja routing dan view yang berbeda di Laravel.</p>

        <div class="route-table-wrap">
            <table class="route-table">
                <thead>
                    <tr>
                        <th scope="col">URL Rute</th>
                        <th scope="col">Cara Kerja</th>
                        <th scope="col">Coba Buka</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>/</code></td>
                        <td>Mengembalikan view <code>hello.blade.php</code> yang memakai layout utama.</td>
                        <td><a class="route-link" href="{{ route('home') }}">Buka /</a></td>
                    </tr>
                    <tr>
                        <td><code>/about</code></td>
                        <td>Mengirim data array dari <code>routes/web.php</code> ke view <code>about.blade.php</code>.</td>
                        <td><a class="route-link" href="{{ route('about') }}">Buka /about</a></td>
                    </tr>
                    <tr>
                        <td><code>/sapa/{nama?}</code></td>
                        <td>Menerima parameter rute opsional atau query string ke view <code>greet.blade.php</code>.</td>
                        <td><a class="route-link" href="{{ route('greet', ['nama' => 'Mahasiswa']) }}">Buka /sapa/Mahasiswa</a></td>
                    </tr>
                    <tr>
                        <td><code>/hello-text</code></td>
                        <td>Mengembalikan teks langsung dari route closure tanpa file view.</td>
                        <td><a class="route-link" href="{{ route('hello.text') }}">Buka /hello-text</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
@endsection
