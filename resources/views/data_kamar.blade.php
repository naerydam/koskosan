@extends('layout_admin')

@section('title', 'Data Kamar')

@section('content')

@php
    $daftarKamar = $kamars ?? collect();
@endphp

<header class="topbar">
    <div>
        <h1>Data Kamar</h1>
        <div class="sub">
            Kelola harga, fasilitas, dan status kamar kos.
        </div>
    </div>

    <a class="btn" href="{{ url('/admin/kamar/create') }}">
        + Tambah Kamar
    </a>
</header>

{{-- NOTIFIKASI --}}
@if (session('success'))
    <div class="card">
        <p style="color: green; margin: 0;">
            {{ session('success') }}
        </p>
    </div>
@endif

@if ($errors->any())
    <div class="card">
        <div style="color: red;">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    </div>
@endif

{{-- FORM TAMBAH KAMAR --}}
@if (isset($tambahKamar) && $tambahKamar)

    <div class="card">
        <div class="toolbar">
            <div>
                <h3 class="section-title">Form Tambah Kamar</h3>
                <p class="sub">Masukkan informasi kamar baru.</p>
            </div>

            <a href="{{ url('/admin/kamar') }}" class="btn light">
                Batal
            </a>
        </div>

        <form action="{{ url('/admin/kamar') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nomor Kamar</label>
                <input
                    type="text"
                    name="nomor_kamar"
                    value="{{ old('nomor_kamar') }}"
                    placeholder="Contoh: A-01"
                    required
                >
            </div>

            <div class="form-group">
                <label>Tipe Kamar</label>
                <select name="tipe" required>
                    <option value="">-- Pilih Tipe Kamar --</option>
                    <option value="AC" {{ old('tipe') == 'AC' ? 'selected' : '' }}>
                        AC
                    </option>
                    <option value="Non-AC" {{ old('tipe') == 'Non-AC' ? 'selected' : '' }}>
                        Non-AC
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga per Bulan (Rp)</label>
                <input
                    type="number"
                    name="harga"
                    value="{{ old('harga') }}"
                    placeholder="Contoh: 1800000"
                    min="0"
                    required
                >
            </div>

            <div class="form-group">
                <label>Fasilitas</label>
                <textarea
                    name="fasilitas"
                    placeholder="Contoh: Kasur, Lemari, AC, Wi-Fi"
                >{{ old('fasilitas') }}</textarea>
            </div>

            <div class="form-group">
                <label>Status Kamar</label>
                <select name="status" required>
                    <option value="Tersedia" {{ old('status', 'Tersedia') == 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="Terisi" {{ old('status') == 'Terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>
                </select>
            </div>

            <button type="submit" class="btn">
                Simpan Kamar
            </button>
        </form>
    </div>

@endif

{{-- FORM EDIT KAMAR --}}
@if (isset($editKamar))

    <div class="card">
        <div class="toolbar">
            <div>
                <h3 class="section-title">Edit Data Kamar</h3>
                <p class="sub">Perbarui informasi kamar kos.</p>
            </div>

            <a href="{{ url('/admin/kamar') }}" class="btn light">
                Batal
            </a>
        </div>

        <form action="{{ url('/admin/kamar/' . $editKamar->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Nomor Kamar</label>
                <input
                    type="text"
                    name="nomor_kamar"
                    value="{{ old('nomor_kamar', $editKamar->nomor_kamar) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label>Tipe Kamar</label>
                <select name="tipe" required>
                    <option value="AC" {{ old('tipe', $editKamar->tipe) == 'AC' ? 'selected' : '' }}>
                        AC
                    </option>
                    <option value="Non-AC" {{ old('tipe', $editKamar->tipe) == 'Non-AC' ? 'selected' : '' }}>
                        Non-AC
                    </option>
                </select>
            </div>

            <div class="form-group">
                <label>Harga per Bulan (Rp)</label>
                <input
                    type="number"
                    name="harga"
                    value="{{ old('harga', $editKamar->harga) }}"
                    min="0"
                    required
                >
            </div>

            <div class="form-group">
                <label>Fasilitas</label>
                <textarea name="fasilitas" placeholder="Masukkan fasilitas kamar">{{ old('fasilitas', $editKamar->fasilitas) }}</textarea>
            </div>

            <div class="form-group">
                <label>Status Kamar</label>
                <select name="status" required>
                    <option value="Tersedia" {{ old('status', $editKamar->status) == 'Tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>
                    <option value="Terisi" {{ old('status', $editKamar->status) == 'Terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>
                </select>
            </div>

            <button type="submit" class="btn">
                Simpan Perubahan
            </button>
        </form>
    </div>

@endif

{{-- TABEL DATA KAMAR --}}
<div class="card">

    <div class="toolbar">
        <div>
            <span class="pill">
                Semua ({{ $daftarKamar->count() }})
            </span>
        </div>

        <form method="GET" action="{{ url('/admin/kamar') }}">
            <input
                type="text"
                name="q"
                value="{{ request('q') }}"
                placeholder="Cari nomor kamar"
                aria-label="Cari kamar"
            >
        </form>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomor Kamar</th>
                    <th>Tipe</th>
                    <th>Harga per Bulan</th>
                    <th>Fasilitas</th>
                    <th>Penghuni</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($daftarKamar as $kamar)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kamar->nomor_kamar }}</td>
                        <td>{{ $kamar->tipe }}</td>

                        <td>
                            Rp {{ number_format((float) $kamar->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $kamar->fasilitas ?? '-' }}</td>
                        <td>{{ $kamar->penghuni ?? '-' }}</td>

                        <td>
                            @if ($kamar->status == 'Terisi')
                                <span class="pill">Terisi</span>
                            @else
                                <span class="pill warn">Tersedia</span>
                            @endif
                        </td>

                        <td>
                            <a
                                class="btn light small"
                                href="{{ url('/admin/kamar/' . $kamar->id . '/edit') }}"
                            >
                                Ubah
                            </a>

                            <form
                                method="POST"
                                action="{{ url('/admin/kamar/' . $kamar->id) }}"
                                style="display:inline"
                                onsubmit="return confirm('Yakin ingin menghapus kamar ini?')"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn danger small">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="8" class="empty">
                            Belum ada data kamar yang tersedia.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="sub">
        Menampilkan {{ $daftarKamar->count() }} data kamar.
    </p>

</div>

@endsection
