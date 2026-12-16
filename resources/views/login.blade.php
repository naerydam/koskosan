<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk - Sistem Manajemen Kos</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f3f6f4;
    color: #24312e;
}

.login {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1fr 1fr;
    max-width: 1100px;
    margin: auto;
    padding: 35px;
}

.intro {
    background: #0d403a;
    color: #fff;
    padding: 55px 45px;
    border-radius: 14px 0 0 14px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.intro h1 {
    font-size: 32px;
    line-height: 1.2;
    max-width: 330px;
}

.intro p {
    color: #c5d9d3;
    line-height: 1.7;
    font-size: 13px;
    max-width: 350px;
}

.panel {
    background: white;
    padding: 55px 50px;
    border-radius: 0 14px 14px 0;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.panel h2 {
    margin: 0 0 8px;
}

.muted {
    color: #788580;
    font-size: 12px;
    line-height: 1.6;
}

.form-group {
    margin-top: 20px;
}

.form-group label {
    display: block;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 8px;
}

.form-group input {
    width: 100%;
    padding: 13px;
    border: 1px solid #dce5e0;
    border-radius: 7px;
    font-size: 14px;
    outline: none;
}

.form-group input:focus {
    border-color: #087d70;
}

.btn {
    margin-top: 25px;
    background: #087d70;
    color: white;
    border: 0;
    padding: 15px;
    border-radius: 7px;
    width: 100%;
    cursor: pointer;
    font-size: 15px;
    font-weight: bold;
}

.btn:hover {
    background: #0d403a;
}

.register-text {
    text-align: center;
    font-size: 12px;
    color: #788580;
    margin-top: 18px;
}

.register-text a {
    color: #087d70;
    font-weight: bold;
    text-decoration: none;
}

.register-text a:hover {
    text-decoration: underline;
}

@media(max-width:700px) {
    .login {
        display: block;
        padding: 15px;
    }

    .intro {
        border-radius: 12px 12px 0 0;
        padding: 25px;
    }

    .intro h1 {
        font-size: 24px;
    }

    .panel {
        border-radius: 0 0 12px 12px;
        padding: 28px;
    }
}
</style>
</head>

<body>

<div class="login">

    <section class="intro">
        <div>
            <small>SISTEM MANAJEMEN KOS</small>

            <h1>Kelola kos tanpa buku catatan.</h1>

            <p>
                Kelola kamar, penyewa, tagihan bulanan,
                dan keluhan dalam satu tempat.
                Pantau aktivitas kos dengan lebih mudah.
            </p>
        </div>

        <p>
            • Tagihan tercatat setiap bulan<br>
            • Verifikasi bukti transfer dalam satu klik<br>
            • Laporan pemasukan dapat dicetak
        </p>
    </section>

    <section class="panel">

        <h2>Selamat Datang!</h2>

        <p class="muted">
            Silakan masukkan email dan password Anda
            untuk masuk ke sistem.
        </p>

        @if(session('success'))
            <div style="color:green;font-size:12px;margin-top:12px">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div style="color:#b44d4d;font-size:12px;margin-top:12px">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div style="color:#b44d4d;font-size:12px;margin-top:12px">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button class="btn" type="submit">
                Masuk
            </button>

        </form>

        <div class="register-text">
            Belum punya akun?
            <a href="{{ url('/registrasi') }}">Daftar sekarang</a>
        </div>

    </section>

</div>

</body>
</html>
