@extends('layouts.app')

@section('title', 'Sapa ' . $nama . ' | Latihan Laravel Pertemuan 13')

@section('content')
    <section class="page-intro">
        <p class="page-kicker">Latihan Parameter Rute</p>
        <h1>Halo, {{ $nama }}!</h1>
        <p>
            Nama di atas berasal dari parameter URL <code>/sapa/{nama?}</code> atau input form
            di bawah ini. Jika tidak diisi, nilai bawaannya adalah <code>Mahasiswa</code>.
        </p>
    </section>

    <section aria-labelledby="judul-coba-parameter">
        <h2 id="judul-coba-parameter">Uji Parameter Nama</h2>
        <div class="panel">
            <form class="greet-form" method="GET" action="{{ route('greet') }}">
                <div class="form-field">
                    <label class="form-label" for="input-nama">Masukkan nama sapaan</label>
                    <input
                        id="input-nama"
                        class="form-input"
                        type="text"
                        name="nama"
                        value="{{ $inputNama }}"
                        placeholder="Contoh: Dunia"
                    >
                </div>
                <button class="btn-primary" type="submit">Tampilkan Sapaan</button>
            </form>

            @if ($pesanKosong)
                <p class="alert-info" role="status">
                    Input nama masih kosong, sehingga rute menggunakan nilai bawaan: {{ $nama }}.
                </p>
            @endif

            <div class="chip-row" aria-label="Contoh tautan parameter rute">
                <a class="chip-link" href="{{ route('greet', ['nama' => 'Dunia']) }}">/sapa/Dunia</a>
                <a class="chip-link" href="{{ route('greet', ['nama' => 'Laravel']) }}">/sapa/Laravel</a>
                <a class="chip-link" href="{{ route('greet', ['nama' => 'Mahasiswa']) }}">/sapa/Mahasiswa</a>
            </div>
        </div>
    </section>
@endsection
