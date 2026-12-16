@extends('layout_admin')

@section('title', 'Dashboard')

@section('content')

<header class="topbar">
    <div>
        <h1>Dashboard</h1>
        <div class="sub">
            {{ now()->locale('id')->translatedFormat('l, d F Y') }}
            · Data ringkasan kos
        </div>
    </div>

    <form action="{{ url('/logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn light">
            Keluar
        </button>
    </form>
</header>

{{-- NOTIFIKASI --}}
@if(session('success'))
    <div class="card" style="margin-bottom:15px;">
        <span style="color:green;">
            {{ session('success') }}
        </span>
    </div>
@endif

@if($errors->any())
    <div class="card" style="margin-bottom:15px;">
        @foreach($errors->all() as $error)
            <p style="color:red;">{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- STATISTIK --}}
<section class="stats">

    <div class="card stat">
        <small>Kamar terisi</small>
        <strong>{{ $kamarTerisi }} dari {{ $totalKamar }}</strong>
        <span class="sub">{{ $persentaseTerisi }}% kamar terisi</span>
    </div>

    <div class="card stat">
        <small>Kamar kosong</small>
        <strong>{{ $kamarKosong }}</strong>
        <span class="sub">Kamar tersedia</span>
    </div>

    <div class="card stat">
        <small>Total pemasukan</small>
        <strong>{{ $pemasukan }}</strong>
        <span class="sub">Dari pembayaran terverifikasi</span>
    </div>

</section>

{{-- STATUS TAGIHAN --}}
<div class="card">
    <div class="section-title">Status tagihan</div>

    <strong style="font-size:22px">
        {{ $jumlahTagihan }} tagihan
    </strong>

    <div class="sub">
        Menunggu pembayaran atau verifikasi
    </div>
</div>

{{-- GRAFIK DAN VERIFIKASI --}}
<section class="grid2">

    <div class="card">
        <h3 class="section-title">Pemasukan 6 bulan terakhir</h3>

        <div class="bars">
            @foreach($grafik as $index => $nilai)
                <div class="bar" style="height:{{ $nilai }}%">
                    <span>
                        {{ $grafikLabel[$index] }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h3 class="section-title">Menunggu verifikasi</h3>

        @forelse($menungguVerifikasi as $item)

            <div style="margin-top:15px;">

                <strong>
                    {{ $item->tagihan->penyewa->nama_lengkap ?? 'Penyewa tidak ditemukan' }}
                </strong>

                <div class="sub">
                    Kamar:
                    {{ $item->tagihan->kamar->nomor_kamar ?? '-' }}
                    ·
                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                </div>

            </div>

        @empty
            <p class="muted">
                Tidak ada pembayaran yang menunggu verifikasi.
            </p>
        @endforelse
    </div>

</section>

{{-- KELUHAN TERBARU --}}
<div class="card">
    <h3 class="section-title">Keluhan terbaru</h3>

    @forelse($keluhanTerbaru as $keluhan)

        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:15px;">

            <div>
                <strong>{{ $keluhan->judul }}</strong>

                <div class="sub">
                    {{ $keluhan->penyewa->nama_lengkap ?? 'Penyewa tidak ditemukan' }}
                </div>
            </div>

            <span class="pill">
                {{ $keluhan->status }}
            </span>

        </div>

    @empty
        <p class="muted">
            Belum ada keluhan dari penyewa.
        </p>
    @endforelse
</div>

{{-- VIEW DATA PENYEWA --}}
<div class="card">

    <div class="toolbar">
        <div>
            <h3 class="section-title">View Data Penyewa</h3>
            <p class="sub">
                Daftar seluruh penyewa yang telah melakukan registrasi.
            </p>
        </div>

        <a href="{{ url('/registrasi') }}" class="btn">
            + Tambah Penyewa
        </a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penyewa as $data)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $data->nama_lengkap }}</td>
                        <td>{{ $data->username }}</td>
                        <td>{{ $data->email }}</td>
                        <td>{{ $data->nomor_telepon }}</td>
                        <td>{{ $data->alamat }}</td>

                        <td>
                            <a href="{{ url('/admin/penyewa/'.$data->id.'/edit') }}"
                               class="btn light small">
                                Edit
                            </a>

                            <form action="{{ url('/admin/penyewa/'.$data->id) }}"
                                  method="POST"
                                  style="display:inline"
                                  onsubmit="return confirm('Yakin ingin menghapus data penyewa ini?')">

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
                        <td colspan="7" class="empty">
                            Belum ada data penyewa yang terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="sub">
        Total penyewa: {{ $penyewa->count() }} orang
    </p>

</div>

@endsection
