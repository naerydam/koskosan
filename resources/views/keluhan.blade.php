@extends('layout_penyewa')

@section('title', 'Keluhan')

@section('content')

<h1>Keluhan</h1>
<p class="muted">
    Sampaikan kendala yang terjadi di kamar atau area kos.
</p>

{{-- Pesan berhasil --}}
@if(session('success'))
    <p class="pill">{{ session('success') }}</p>
@endif

{{-- Pesan kesalahan --}}
@if($errors->any())
    <div class="card" style="color:#b44d4d">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- FORM PENGAJUAN KELUHAN --}}
<form class="card"
      method="POST"
      action="{{ url('/penyewa/keluhan') }}"
      enctype="multipart/form-data">

    @csrf

    <h3 style="margin-top:0">Ajukan Keluhan Baru</h3>

    <div class="field">
        <label for="judul">Judul Keluhan</label>
        <input
            id="judul"
            name="judul"
            value="{{ old('judul') }}"
            placeholder="Contoh: AC tidak dingin"
            required
        >
    </div>

    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea
            id="deskripsi"
            name="deskripsi"
            rows="4"
            placeholder="Ceritakan masalah yang terjadi..."
            required
        >{{ old('deskripsi') }}</textarea>
    </div>

    <div class="field">
        <label for="foto">Foto (Opsional)</label>
        <input
            id="foto"
            type="file"
            name="foto"
            accept=".jpg,.jpeg,.png,image/jpeg,image/png"
        >
        <small class="muted">
            Format JPG, JPEG, atau PNG. Maksimal 2 MB.
        </small>
    </div>

    <button class="btn" type="submit">
        Kirim Keluhan
    </button>

</form>


{{-- RIWAYAT KELUHAN --}}
<div class="card">

    <h3 style="margin-top:0">Riwayat Keluhan</h3>

    @forelse($keluhans as $keluhan)

        <div style="padding:12px 0;border-bottom:1px solid #e6ece8">

            <strong>{{ $keluhan->judul }}</strong>

            <p class="muted">
                {{ $keluhan->created_at->format('d M Y') }}
            </p>

            <p>
                {{ $keluhan->deskripsi }}
            </p>

            <span class="pill">
                {{ $keluhan->status }}
            </span>

            @if($keluhan->foto)
                <p>
                    <a href="{{ asset('storage/' . $keluhan->foto) }}"
                       target="_blank">
                        Lihat Foto Keluhan
                    </a>
                </p>
            @endif

            @if($keluhan->tanggapan)
                <div style="background:#f3f6f4;padding:12px;border-radius:8px;margin-top:10px">
                    <strong>Tanggapan Admin:</strong>
                    <p>{{ $keluhan->tanggapan }}</p>
                </div>
            @endif

        </div>

    @empty

        <p class="muted">
            Belum ada keluhan yang diajukan.
        </p>

    @endforelse

</div>

@endsection
