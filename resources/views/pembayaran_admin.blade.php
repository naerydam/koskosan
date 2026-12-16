@extends('layout_admin')

@section('title', 'Pembayaran')

@section('content')

<header class="topbar">
    <div>
        <h1>Data Pembayaran</h1>
        <div class="sub">Kelola dan verifikasi pembayaran penyewa.</div>
    </div>
</header>

@php
    $daftarPembayaran = $pembayarans ?? collect();

    $totalPembayaran = $daftarPembayaran->count();
    $menunggu = $daftarPembayaran->where('status', 'Menunggu Verifikasi')->count();
    $terverifikasi = $daftarPembayaran->where('status', 'Terverifikasi')->count();
@endphp

@if(session('success'))
    <div class="card" style="color:green; margin-bottom:16px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="color:#b44d4d; margin-bottom:16px;">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="stats">
    <div class="card stat">
        <small>Total Pembayaran</small>
        <strong>{{ $totalPembayaran }}</strong>
        <span class="sub">Seluruh transaksi</span>
    </div>

    <div class="card stat">
        <small>Menunggu Verifikasi</small>
        <strong>{{ $menunggu }}</strong>
        <span class="sub">Perlu diperiksa</span>
    </div>

    <div class="card stat">
        <small>Pembayaran Terverifikasi</small>
        <strong>{{ $terverifikasi }}</strong>
        <span class="sub">Sudah dikonfirmasi</span>
    </div>
</div>

<div class="card">
    <h3 class="section-title">Daftar Pembayaran</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Kamar</th>
                    <th>Periode</th>
                    <th>Nominal</th>
                    <th>Tanggal Bayar</th>
                    <th>Bukti</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($daftarPembayaran as $index => $pembayaran)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td>
                            {{ $pembayaran->tagihan->penyewa->nama_lengkap ?? '-' }}
                        </td>

                        <td>
                            {{ $pembayaran->tagihan->kamar->nomor_kamar ?? '-' }}
                        </td>

                        <td>
                            {{ $pembayaran->tagihan->bulan ?? '-' }}
                            {{ $pembayaran->tagihan->tahun ?? '' }}
                        </td>

                        <td>
                            Rp {{ number_format($pembayaran->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($pembayaran->tanggal_bayar)->format('d-m-Y') }}
                        </td>

                        <td>
                            @if($pembayaran->bukti_bayar)
                                <a href="{{ asset('storage/' . $pembayaran->bukti_bayar) }}"
                                   target="_blank"
                                   class="btn small">
                                    Lihat Bukti
                                </a>
                            @else
                                -
                            @endif
                        </td>

                        <td>
                            @if($pembayaran->status == 'Menunggu Verifikasi')
                                <span class="pill warn">Menunggu</span>
                            @elseif($pembayaran->status == 'Terverifikasi')
                                <span class="pill">Terverifikasi</span>
                            @else
                                <span class="pill warn">Ditolak</span>
                            @endif
                        </td>

                        <td>
                            @if($pembayaran->status == 'Menunggu Verifikasi')
                                <div style="display:flex; gap:6px; flex-wrap:wrap;">

                                    <form method="POST"
                                          action="{{ url('/admin/pembayaran/' . $pembayaran->id . '/verifikasi') }}"
                                          onsubmit="return confirm('Yakin ingin memverifikasi pembayaran ini?')">
                                        @csrf
                                        <button type="submit" class="btn small">
                                            Verifikasi
                                        </button>
                                    </form>

                                    <form method="POST"
                                          action="{{ url('/admin/pembayaran/' . $pembayaran->id . '/tolak') }}"
                                          onsubmit="return confirm('Yakin ingin menolak pembayaran ini?')">
                                        @csrf
                                        <input type="hidden" name="catatan"
                                               value="Bukti pembayaran ditolak oleh admin.">
                                        <button type="submit" class="btn small"
                                                style="background:#b44d4d;">
                                            Tolak
                                        </button>
                                    </form>

                                </div>
                            @else
                                <span class="sub">Tidak ada aksi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" style="text-align:center; padding:25px;">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
