
@extends('layout_penyewa')

@section('title', 'Profil Penyewa')

@section('content')

<h1>Profil Saya</h1>
<p class="muted">Kelola informasi akun penyewa kos.</p>

@if(session('success'))
    <div class="card" style="color:green;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="card" style="color:#dc3545;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- INFORMASI PROFIL --}}
<div class="card">

    <div style="text-align:center;padding:15px">
        <div style="font-size:55px">👤</div>

        <h2>{{ $penyewa->nama_lengkap }}</h2>

        <span class="pill">Penyewa Aktif</span>
    </div>

    <form action="{{ url('/penyewa/profil') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="nama_lengkap">Nama Lengkap</label>
            <input
                type="text"
                id="nama_lengkap"
                name="nama_lengkap"
                value="{{ old('nama_lengkap', $penyewa->nama_lengkap) }}"
                required
            >
        </div>

        <div class="field">
            <label for="username">Username</label>
            <input
                type="text"
                id="username"
                name="username"
                value="{{ old('username', $penyewa->username) }}"
                required
            >
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $penyewa->email) }}"
                required
            >
        </div>

        <div class="field">
            <label for="nomor_telepon">Nomor Telepon</label>
            <input
                type="text"
                id="nomor_telepon"
                name="nomor_telepon"
                value="{{ old('nomor_telepon', $penyewa->nomor_telepon) }}"
            >
        </div>

        <div class="field">
            <label for="alamat">Alamat</label>
            <textarea
                id="alamat"
                name="alamat"
                rows="3"
            >{{ old('alamat', $penyewa->alamat) }}</textarea>
        </div>

        <button type="submit" class="btn">
            Simpan Perubahan Profil
        </button>
    </form>

</div>

{{-- GANTI PASSWORD --}}
<div class="card" style="margin-top:20px;">

    <h3>Ganti Password</h3>

    <form action="{{ url('/penyewa/profil/password') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="password_lama">Password Lama</label>
            <input
                type="password"
                id="password_lama"
                name="password_lama"
                required
            >
        </div>

        <div class="field">
            <label for="password_baru">Password Baru</label>
            <input
                type="password"
                id="password_baru"
                name="password_baru"
                minlength="8"
                required
            >
        </div>

        <div class="field">
            <label for="password_baru_confirmation">
                Konfirmasi Password Baru
            </label>
            <input
                type="password"
                id="password_baru_confirmation"
                name="password_baru_confirmation"
                minlength="8"
                required
            >
        </div>

        <button type="submit" class="btn">
            Perbarui Password
        </button>
    </form>

</div>

{{-- LOGOUT --}}
<div class="card" style="margin-top:20px;">

    <h3>Keluar dari Akun</h3>

    <p class="muted">
        Jika sudah selesai menggunakan aplikasi,
        silakan keluar dari akun Anda.
    </p>

    <form
        action="{{ url('/logout') }}"
        method="POST"
        onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun?')"
    >
        @csrf

        <button
            type="submit"
            class="btn"
            style="background:#dc3545;"
        >
            Logout
        </button>
    </form>

</div>

@endsection
