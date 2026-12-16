
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Penyewa</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px 15px;
            background: #f3f6f4;
            font-family: Arial, sans-serif;
            color: #24312e;
        }

        .container {
            width: 100%;
            max-width: 450px;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 25px rgba(0,0,0,.06);
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
        }

        .header h2 {
            color: #0d403a;
            margin-bottom: 8px;
        }

        .header p {
            color: #788580;
            font-size: 13px;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce4df;
            border-radius: 8px;
            font-size: 13px;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #087d70;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #087d70;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0d403a;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            margin-top: 20px;
        }

        .footer a {
            color: #087d70;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <h2>Registrasi Akun</h2>
        <p>Silakan buat akun untuk menggunakan layanan kos.</p>
    </div>

    <form action="{{ url('/registrasi') }}" method="POST">
        @csrf

        <div class="field">
            <label>Nama Lengkap</label>
            <input type="text" name="nama_lengkap"
                   placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="field">
            <label>Username</label>
            <input type="text" name="username"
                   placeholder="Buat username" required>
        </div>

        <div class="field">
            <label>Email</label>
            <input type="email" name="email"
                   placeholder="Masukkan email" required>
        </div>

        <div class="field">
            <label>Nomor Telepon</label>
            <input type="tel" name="nomor_telepon"
                   placeholder="Masukkan nomor telepon" required>
        </div>

        <div class="field">
            <label>Alamat</label>
            <textarea name="alamat" rows="3"
                      placeholder="Masukkan alamat" required></textarea>
        </div>

        <div class="field">
            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Buat password" required>
        </div>

        <div class="field">
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   placeholder="Ulangi password" required>
        </div>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="footer">
        Sudah memiliki akun?
        <a href="{{ url('/login') }}">Login di sini</a>
    </div>

</div>

</body>
</html>
