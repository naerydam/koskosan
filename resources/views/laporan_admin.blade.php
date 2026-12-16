@extends('layout_admin')

@section('title', 'Laporan Kos')

@section('content')

<header class="topbar">
    <div>
        <h1>Laporan Kos</h1>
        <div class="sub">Ringkasan informasi dan aktivitas kos.</div>
    </div>

    <a href="{{ url('/admin/laporan/cetak') }}?bulan={{ $bulan }}&tahun={{ $tahun }}"
       class="btn"
       target="_blank"
       style="text-decoration:none;">
        Cetak Laporan
    </a>
</header>

@if ($errors->any())
    <div class="card" style="color:red">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@if(session('success'))
    <div class="card" style="color:green">
        {{ session('success') }}
    </div>
@endif

{{-- Ringkasan Statistik --}}
<div class="stats">

    <div class="card stat">
        <small>Total Penyewa</small>
        <strong>{{ $totalPenyewa }}</strong>
        <span class="sub">Seluruh penyewa terdaftar</span>
    </div>

    <div class="card stat">
        <small>Total Kamar</small>
        <strong>{{ $totalKamar }}</strong>
        <span class="sub">Seluruh kamar kos</span>
    </div>

    <div class="card stat">
        <small>Total Pemasukan</small>
        <strong>
            Rp {{ number_format($totalPembayaran, 0, ',', '.') }}
        </strong>
        <span class="sub">Pembayaran terverifikasi</span>
    </div>

</div>

{{-- Filter Periode --}}
<div class="card">
    <h3 class="section-title">Filter Laporan</h3>

    <form action="{{ url('/admin/laporan/filter') }}" method="GET">

        <div style="display:flex; gap:12px; flex-wrap:wrap;">

            <div class="field" style="flex:1; min-width:150px;">
                <label for="bulan">Bulan</label>

                <select name="bulan" id="bulan">
                    <option value="">Semua Bulan</option>

                    @foreach(range(1, 12) as $angka)
                        <option value="{{ $angka }}"
                            {{ (string)$bulan === (string)$angka ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($angka)->translatedFormat('F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field" style="flex:1; min-width:150px;">
                <label for="tahun">Tahun</label>

                <select name="tahun" id="tahun">
                    <option value="">Semua Tahun</option>

                    @foreach(range(2025, 2030) as $angka)
                        <option value="{{ $angka }}"
                            {{ (string)$tahun === (string)$angka ? 'selected' : '' }}>
                            {{ $angka }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="align-self:end; padding-bottom:12px;">
                <button type="submit" class="btn">
                    Terapkan Filter
                </button>

                <a href="{{ url('/admin/laporan') }}"
                   class="btn"
                   style="text-decoration:none; background:#777;">
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

{{-- Ringkasan Laporan --}}
<div class="card">
    <h3 class="section-title">Ringkasan Laporan</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Keterangan</th>
                    <th>Jumlah</th>
                </tr>
            </thead>

            <tbody>
                <tr>
                    <td>1</td>
                    <td>Kamar Terisi</td>
                    <td>{{ $kamarTerisi }} Kamar</td>
                </tr>

                <tr>
                    <td>2</td>
                    <td>Kamar Kosong</td>
                    <td>{{ $kamarKosong }} Kamar</td>
                </tr>

                <tr>
                    <td>3</td>
                    <td>Pembayaran Terverifikasi</td>
                    <td>{{ $jumlahPembayaran }} Pembayaran</td>
                </tr>

                <tr>
                    <td>4</td>
                    <td>Keluhan Belum Selesai</td>
                    <td>{{ $keluhanBelumSelesai }} Keluhan</td>
                </tr>

                <tr>
                    <td>5</td>
                    <td>Total Tagihan</td>
                    <td>{{ $totalTagihan }} Tagihan</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

{{-- Riwayat Pembayaran --}}
<div class="card">
    <h3 class="section-title">Riwayat Pembayaran</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Kamar</th>
                    <th>Tanggal Bayar</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($laporans as $laporan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $laporan->tagihan->penyewa->nama_lengkap ?? '-' }}
                        </td>

                        <td>
                            {{ $laporan->tagihan->kamar->nomor_kamar ?? '-' }}
                        </td>

                        <td>
                            {{ $laporan->tanggal_bayar
                                ? \Carbon\Carbon::parse($laporan->tanggal_bayar)->format('d-m-Y')
                                : '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($laporan->jumlah, 0, ',', '.') }}
                        </td>

                        <td>
                            <span class="pill">
                                {{ $laporan->status }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center;">
                            Belum ada data pembayaran.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
