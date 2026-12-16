@extends('layout_penyewa')

@section('title', 'Tagihan Penyewa')

@section('content')

<h1>Tagihan Saya</h1>
<p class="muted">Informasi pembayaran sewa kamar Anda.</p>

@if(session('success'))
    <div class="card" style="color: #087d50; margin-bottom: 16px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="color: #c0392b; margin-bottom: 16px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="card">
    <strong>Daftar Tagihan</strong>

    @forelse($tagihans ?? [] as $tagihan)

        <div style="padding: 16px 0; border-bottom: 1px solid #e6ece8;">

            <span class="pill
                {{ $tagihan->status == 'Lunas' ? '' : 'warn' }}">
                {{ $tagihan->status }}
            </span>

            <h3>
                Tagihan {{ $tagihan->bulan }} {{ $tagihan->tahun }}
            </h3>

            <h2>
                Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
            </h2>

            <p class="muted">
                Kamar:
                {{ $tagihan->kamar->nomor_kamar ?? '-' }}
            </p>

            <p class="muted">
                Jatuh tempo:
                {{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d-m-Y') }}
            </p>

            @if($tagihan->status == 'Belum Dibayar')
                <a href="{{ url('/penyewa/upload-bukti') }}"
                   class="btn">
                    Upload Bukti Pembayaran
                </a>
            @elseif($tagihan->status == 'Menunggu Verifikasi')
                <p class="muted">
                    Bukti pembayaran sedang diperiksa oleh admin.
                </p>
            @elseif($tagihan->status == 'Lunas')
                <p class="muted">
                    Pembayaran sudah lunas.
                </p>
            @endif

        </div>

    @empty

        <p class="muted">
            Belum ada tagihan yang tersedia.
        </p>

    @endforelse
</div>

@endsection
