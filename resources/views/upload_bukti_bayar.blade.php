@extends('layout_penyewa')

@section('title', 'Upload Bukti Bayar')

@section('content')

<a href="/penyewa/beranda" class="muted" style="text-decoration:none">
    ← Kembali ke beranda
</a>

<h1>Upload Bukti Pembayaran</h1>
<p class="muted">Kirim bukti pembayaran tagihan kamar Anda.</p>

@if(session('success'))
    <div class="card" style="color:green; margin-bottom:16px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="color:#b44d4d; margin-bottom:16px;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form class="card"
      method="POST"
      action="{{ url('/penyewa/upload-bukti') }}"
      enctype="multipart/form-data">

    @csrf

    <div class="field">
        <label for="tagihan_id">Pilih Tagihan</label>

        <select name="tagihan_id" id="tagihan_id" required>
            <option value="">-- Pilih Tagihan --</option>

            @foreach($tagihans ?? [] as $tagihan)
                @if($tagihan->status == 'Belum Dibayar')
                    <option value="{{ $tagihan->id }}"
                        {{ old('tagihan_id') == $tagihan->id ? 'selected' : '' }}>
                        {{ $tagihan->bulan }} {{ $tagihan->tahun }}
                        - Rp {{ number_format($tagihan->nominal, 0, ',', '.') }}
                    </option>
                @endif
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="tanggal_bayar">Tanggal Bayar</label>
        <input type="date"
               name="tanggal_bayar"
               id="tanggal_bayar"
               value="{{ old('tanggal_bayar') }}"
               required>
    </div>

    <div class="field">
        <label for="bukti_bayar">Bukti Pembayaran</label>

        <input type="file"
               name="bukti_bayar"
               id="bukti_bayar"
               accept="image/jpeg,image/png,image/jpg,application/pdf"
               required>

        <small class="muted">
            Format JPG, JPEG, PNG, atau PDF. Maksimal 2 MB.
        </small>
    </div>

    <button class="btn" type="submit">
        Kirim Bukti Pembayaran
    </button>

</form>

@endsection
