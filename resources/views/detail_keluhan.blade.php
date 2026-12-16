@extends('layout_admin')

@section('title', 'Detail Keluhan')

@section('content')

<header class="topbar">
    <div>
        <h1>Detail Keluhan</h1>
        <div class="sub">Lihat dan tindak lanjuti keluhan penyewa.</div>
    </div>
    <a href="{{ url('/admin/keluhan') }}" class="btn small">
        Kembali
    </a>
</header>

@if ($errors->any())
    <div class="card" style="color:red">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="card">
    <h3>Informasi Keluhan</h3>

    <p><strong>Nama Penyewa:</strong>
        {{ $keluhan->penyewa->nama_lengkap ?? '-' }}
    </p>

    <p><strong>Judul:</strong>
        {{ $keluhan->judul }}
    </p>

    <p><strong>Deskripsi:</strong><br>
        {{ $keluhan->deskripsi }}
    </p>

    <p><strong>Tanggal Pengajuan:</strong>
        {{ $keluhan->created_at->format('d M Y, H:i') }}
    </p>

    <p><strong>Status Saat Ini:</strong>
        <span class="pill">{{ $keluhan->status }}</span>
    </p>

    @if ($keluhan->foto)
        <p><strong>Foto Keluhan:</strong></p>
        <a href="{{ asset('storage/' . $keluhan->foto) }}" target="_blank">
            <img
                src="{{ asset('storage/' . $keluhan->foto) }}"
                alt="Foto Keluhan"
                style="max-width:300px; border-radius:10px;"
            >
        </a>
    @endif
</div>

<div class="card">
    <h3>Tindak Lanjut Admin</h3>

    <form action="{{ url('/admin/keluhan/' . $keluhan->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="status">Status Keluhan</label>
            <select name="status" id="status" required>
                <option value="Diajukan"
                    {{ $keluhan->status == 'Diajukan' ? 'selected' : '' }}>
                    Diajukan
                </option>

                <option value="Diproses"
                    {{ $keluhan->status == 'Diproses' ? 'selected' : '' }}>
                    Diproses
                </option>

                <option value="Selesai"
                    {{ $keluhan->status == 'Selesai' ? 'selected' : '' }}>
                    Selesai
                </option>
            </select>
        </div>

        <div class="field">
            <label for="tanggapan">Tanggapan Admin</label>
            <textarea
                name="tanggapan"
                id="tanggapan"
                rows="4"
                placeholder="Tuliskan tanggapan untuk penyewa..."
            >{{ old('tanggapan', $keluhan->tanggapan) }}</textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Perubahan
        </button>
    </form>
</div>

<div class="card">
    <h3>Hapus Keluhan</h3>
    <p class="sub">Keluhan yang dihapus tidak dapat dikembalikan.</p>

    <form action="{{ url('/admin/keluhan/' . $keluhan->id) }}"
          method="POST"
          onsubmit="return confirm('Yakin ingin menghapus keluhan ini?')">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn"
                style="background:#dc3545;">
            Hapus Keluhan
        </button>
    </form>
</div>

@endsection
