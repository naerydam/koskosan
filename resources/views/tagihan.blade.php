@extends('layout_admin')

@section('title', 'Tagihan')

@section('content')

<header class="topbar">
    <div>
        <h1>Tagihan</h1>
        <div class="sub">Kelola tagihan pembayaran penyewa kos</div>
    </div>

    <a href="{{ url('/admin/tagihan/create') }}" class="btn">
        + Tambah Tagihan
    </a>
</header>

{{-- Notifikasi --}}
@if(session('success'))
    <div class="card" style="margin-bottom: 16px; color: #087d50;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="margin-bottom: 16px; color: #c0392b;">
        <strong>Terjadi kesalahan:</strong>
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- FORM TAMBAH TAGIHAN --}}
@if(isset($tambahTagihan) && $tambahTagihan)

<div class="card">
    <h3 class="section-title">Tambah Tagihan</h3>

    <form action="{{ url('/admin/tagihan') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Penyewa</label>
            <select name="penyewa_id" required>
                <option value="">-- Pilih Penyewa --</option>
                @foreach($penyewas as $penyewa)
                    <option value="{{ $penyewa->id }}">
                        {{ $penyewa->nama_lengkap }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kamar</label>
            <select name="kamar_id" required>
                <option value="">-- Pilih Kamar --</option>
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}">
                        {{ $kamar->nomor_kamar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Bulan</label>
            <select name="bulan" required>
                <option value="">-- Pilih Bulan --</option>
                @foreach([
                    'Januari', 'Februari', 'Maret', 'April',
                    'Mei', 'Juni', 'Juli', 'Agustus',
                    'September', 'Oktober', 'November', 'Desember'
                ] as $bulan)
                    <option value="{{ $bulan }}">{{ $bulan }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun"
                   value="{{ date('Y') }}" required>
        </div>

        <div class="form-group">
            <label>Nominal Tagihan</label>
            <input type="number" name="nominal"
                   min="0" required>
        </div>

        <div class="form-group">
            <label>Tanggal Tagihan</label>
            <input type="date" name="tanggal_tagihan" required>
        </div>

        <div class="form-group">
            <label>Tanggal Jatuh Tempo</label>
            <input type="date" name="tanggal_jatuh_tempo" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                <option value="Belum Dibayar">Belum Dibayar</option>
                <option value="Menunggu Verifikasi">Menunggu Verifikasi</option>
                <option value="Lunas">Lunas</option>
            </select>
        </div>

        <button type="submit" class="btn">Simpan Tagihan</button>
        <a href="{{ url('/admin/tagihan') }}" class="btn light">Batal</a>
    </form>
</div>

@endif

{{-- FORM EDIT TAGIHAN --}}
@if(isset($editTagihan))

<div class="card">
    <h3 class="section-title">Edit Tagihan</h3>

    <form action="{{ url('/admin/tagihan/'.$editTagihan->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Penyewa</label>
            <select name="penyewa_id" required>
                @foreach($penyewas as $penyewa)
                    <option value="{{ $penyewa->id }}"
                        {{ $editTagihan->penyewa_id == $penyewa->id ? 'selected' : '' }}>
                        {{ $penyewa->nama_lengkap }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Kamar</label>
            <select name="kamar_id" required>
                @foreach($kamars as $kamar)
                    <option value="{{ $kamar->id }}"
                        {{ $editTagihan->kamar_id == $kamar->id ? 'selected' : '' }}>
                        {{ $kamar->nomor_kamar }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Bulan</label>
            <input type="text" name="bulan"
                   value="{{ $editTagihan->bulan }}" required>
        </div>

        <div class="form-group">
            <label>Tahun</label>
            <input type="number" name="tahun"
                   value="{{ $editTagihan->tahun }}" required>
        </div>

        <div class="form-group">
            <label>Nominal</label>
            <input type="number" name="nominal"
                   value="{{ $editTagihan->nominal }}" required>
        </div>

        <div class="form-group">
            <label>Tanggal Tagihan</label>
            <input type="date" name="tanggal_tagihan"
                   value="{{ $editTagihan->tanggal_tagihan }}" required>
        </div>

        <div class="form-group">
            <label>Jatuh Tempo</label>
            <input type="date" name="tanggal_jatuh_tempo"
                   value="{{ $editTagihan->tanggal_jatuh_tempo }}" required>
        </div>

        <div class="form-group">
            <label>Status</label>
            <select name="status" required>
                @foreach(['Belum Dibayar', 'Menunggu Verifikasi', 'Lunas'] as $status)
                    <option value="{{ $status }}"
                        {{ $editTagihan->status == $status ? 'selected' : '' }}>
                        {{ $status }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn">Simpan Perubahan</button>
        <a href="{{ url('/admin/tagihan') }}" class="btn light">Batal</a>
    </form>
</div>

@endif

{{-- DAFTAR TAGIHAN --}}
<div class="card">

    <div class="toolbar">
        <div>
            <h3 class="section-title">Daftar Tagihan</h3>
            <div class="sub">Informasi tagihan seluruh penyewa</div>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Penyewa</th>
                    <th>Kamar</th>
                    <th>Periode</th>
                    <th>Jumlah</th>
                    <th>Jatuh Tempo</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tagihans ?? [] as $tagihan)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $tagihan->penyewa->nama_lengkap ?? '-' }}
                        </td>

                        <td>
                            {{ $tagihan->kamar->nomor_kamar ?? '-' }}
                        </td>

                        <td>
                            {{ $tagihan->bulan }} {{ $tagihan->tahun }}
                        </td>

                        <td>
                            Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                        </td>

                        <td>
                            {{ \Carbon\Carbon::parse($tagihan->tanggal_jatuh_tempo)->format('d-m-Y') }}
                        </td>

                        <td>
                            <span class="pill
                                {{ $tagihan->status == 'Lunas' ? '' : 'warn' }}">
                                {{ $tagihan->status }}
                            </span>
                        </td>

                        <td>
                            <div style="display:flex; gap:6px; flex-wrap:wrap;">

                                <a href="{{ url('/admin/tagihan/'.$tagihan->id.'/edit') }}"
                                   class="btn small">
                                    Edit
                                </a>

                                <form action="{{ url('/admin/tagihan/'.$tagihan->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus tagihan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn small danger">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" style="text-align:center; padding:25px;">
                            Belum ada data tagihan.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection
