<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Portal Penyewa')</title>

    <style>
        :root {
            --green: #0d403a;
            --green2: #087d70;
            --bg: #f3f6f4;
            --muted: #788580;
            --line: #e6ece8;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: var(--bg);
            font-family: Arial, sans-serif;
            color: #24312e;
        }

        .mobile {
            max-width: 470px;
            min-height: 100vh;
            margin: auto;
            background: #f7f9f7;
            padding: 22px 18px 100px;
        }

        .portal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--line);
            margin-bottom: 15px;
        }

        .portal-header strong {
            display: block;
            font-size: 13px;
            color: var(--green);
        }

        .portal-header span {
            font-size: 11px;
            color: var(--muted);
        }

        .logout-btn {
            background: white;
            color: #b34d4d;
            border: 1px solid #efcccc;
            border-radius: 7px;
            padding: 8px 11px;
            font-size: 11px;
            cursor: pointer;
        }

        h1 {
            font-size: 22px;
            margin: 8px 0;
        }

        .muted {
            color: var(--muted);
            font-size: 12px;
        }

        .card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 17px;
            margin: 15px 0;
        }

        .btn {
            display: block;
            text-align: center;
            text-decoration: none;
            border: 0;
            border-radius: 8px;
            padding: 12px;
            background: var(--green2);
            color: #fff;
            font-size: 13px;
            cursor: pointer;
            width: 100%;
        }

        .btn.light {
            background: #fff;
            color: var(--green);
            border: 1px solid var(--line);
        }

        input, select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #dce4df;
            border-radius: 7px;
            font: inherit;
            font-size: 13px;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin: 0 0 7px;
        }

        .field {
            margin: 14px 0;
        }

        .pill {
            display: inline-block;
            font-size: 10px;
            border-radius: 20px;
            padding: 5px 9px;
            background: #e5f5ed;
            color: #26805a;
        }

        .pill.warn {
            background: #fff2d9;
            color: #a8751b;
        }

        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: min(470px, 100%);
            background: white;
            border-top: 1px solid var(--line);
            display: flex;
            justify-content: space-around;
            padding: 12px 5px;
            z-index: 100;
        }

        .bottom-nav a {
            font-size: 11px;
            color: #60716a;
            text-decoration: none;
            text-align: center;
            line-height: 1.6;
        }

        .bottom-nav a.active {
            color: var(--green2);
            font-weight: bold;
        }
    </style>

    @stack('styles')
</head>

<body>

    <main class="mobile">

        {{-- HEADER PENYEWA --}}
        <header class="portal-header">
            <div>
                <strong>
                    {{ session('user_name', 'Penyewa') }}
                </strong>

                <span>Portal Penyewa</span>
            </div>

            <form action="{{ url('/logout') }}"
                  method="POST"
                  onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">

                @csrf

                <button type="submit" class="logout-btn">
                    Keluar
                </button>
            </form>
        </header>

        @yield('content')

    </main>

    {{-- NAVIGASI PENYEWA --}}
    <nav class="bottom-nav">

        <a href="{{ url('/penyewa/beranda') }}"
           class="{{ request()->is('penyewa/beranda') ? 'active' : '' }}">
            🏠<br>Beranda
        </a>

        <a href="{{ url('/penyewa/tagihan') }}"
           class="{{ request()->is('penyewa/tagihan*') || request()->is('penyewa/upload-bukti') ? 'active' : '' }}">
            💳<br>Tagihan
        </a>

        <a href="{{ url('/penyewa/keluhan') }}"
           class="{{ request()->is('penyewa/keluhan*') ? 'active' : '' }}">
            📝<br>Keluhan
        </a>

        <a href="{{ url('/penyewa/profil') }}"
           class="{{ request()->is('penyewa/profil*') ? 'active' : '' }}">
            👤<br>Profil
        </a>

    </nav>

    @stack('scripts')

</body>
</html>
