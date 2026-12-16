@extends('layout_admin')

@section('title', 'Keluhan Penyewa')

@section('content')

<header class="topbar">
    <div>
        <h1>Keluhan Penyewa</h1>
        <div class="sub">Kelola dan tindak lanjuti keluhan penghuni kos.</div>
    </div>
</header>

{{-- Statistik Keluhan --}}
<div class="stats">
    <div class="card stat">
        <small>Total Keluhan</small>
        <strong>{{ $totalKeluhan }}</strong>
    </div>

    <div class="card stat">
        <small>Keluhan Baru</small>
        <strong>{{ $keluhanBaru }}</strong>
    </div>

    <div class="card stat">
        <small>Selesai</small>
        <strong>{{ $keluhanSelesai }}</strong>
    </div>
</div>

@if(session('success'))
    <div class="card" style="color:green">
        {{ session('success') }}
    </div>
@endif

<div class="card">
    <h3 class="section-title">Daftar Keluhan</h3>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Keluhan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($keluhans as $keluhan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $keluhan->penyewa->nama_lengkap ?? 'Penyewa tidak ditemukan' }}
                        </td>

                        <td>{{ $keluhan->judul }}</td>

                        <td>
                            {{ $keluhan->created_at->format('d M Y') }}
                        </td>

                        <td>
                            <span class="pill">
                                {{ $keluhan->status }}
                            </span>
                        </td>

                        <td>
                            <a href="{{ url('/admin/keluhan/'.$keluhan->id) }}"
                               class="btn small">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align:center">
                            Belum ada keluhan dari penyewa.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
