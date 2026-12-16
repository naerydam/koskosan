@extends('layout_penyewa')

@section('title', 'Beranda Penyewa')

@section('content')

    <!-- HEADER BERANDA -->
    <p class="muted">
        {{ now()->locale('id')->translatedFormat('l, d F Y') }}
    </p>

    <h1>
        Halo, {{ $penyewa->nama_lengkap }} 👋
    </h1>

    <p class="muted">
        Selamat datang di portal penyewa.
    </p>

    <!-- INFORMASI KAMAR -->
    <div class="card" style="background:#0d403a;color:white">

        <div style="color:#c5d9d3;font-size:12px">
            Kamar Anda
        </div>

        @if($tagihan && $tagihan->kamar)
            <h2 style="margin:8px 0">
                {{ $tagihan->kamar->nomor_kamar }}
                ·
                {{ $tagihan->kamar->tipe }}
            </h2>

            <div style="font-size:12px;color:#d6e6e1">
                {{ $tagihan->kamar->fasilitas ?? 'Tidak ada informasi fasilitas.' }}
            </div>
        @else
            <h2 style="margin:8px 0">
                Belum ada informasi kamar
            </h2>
        @endif

    </div>

    <!-- INFORMASI TAGIHAN -->
    <div class="card">

        <strong>Tagihan Terbaru</strong>

        @if($tagihan)

            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:12px">

                <strong>
                    {{ $tagihan->bulan }} {{ $tagihan->tahun }}
                </strong>

                <span class="pill {{ $tagihan->status == 'Lunas' ? '' : 'warn' }}">
                    {{ $tagihan->status }}
                </span>

            </div>

            <h2 style="margin:12px 0">
                Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
            </h2>

            <p class="muted">
                Jatuh tempo:
                {{ $tagihan->tanggal_jatuh_tempo
                    ? \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->locale('id')->translatedFormat('d F Y')
                    : '-' }}
            </p>

            @if($tagihan->status == 'Belum Dibayar')
                <a href="{{ url('/penyewa/upload-bukti') }}" class="btn">
                    Upload Bukti Bayar
                </a>
            @elseif($tagihan->status == 'Menunggu Verifikasi')
                <p class="muted">
                    Bukti pembayaran sedang diperiksa oleh Admin.
                </p>
            @else
                <p class="muted">
                    Tagihan terbaru Anda sudah lunas.
                </p>
            @endif

        @else

            <p class="muted" style="margin-top:12px">
                Belum ada data tagihan untuk akun Anda.
            </p>

        @endif

    </div>

    <!-- RIWAYAT PEMBAYARAN -->
    <div class="card">

        <strong>Riwayat Pembayaran</strong>

        @forelse($riwayat as $item)

            <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;margin-top:15px">

                <span style="font-size:13px">
                    {{ $item->bulan }} {{ $item->tahun }}
                </span>

                <span class="pill {{ $item->status == 'Lunas' ? '' : 'warn' }}">
                    {{ $item->status }}
                </span>

            </div>

        @empty

            <p class="muted" style="margin-top:15px">
                Belum ada riwayat tagihan.
            </p>

        @endforelse

    </div>

@endsection
