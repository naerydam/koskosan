<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Sistem Manajemen Kos')</title>

    <style>
        :root {
            --green: #0d403a;
            --green2: #087d70;
            --bg: #f3f6f4;
            --text: #24312e;
            --muted: #788580;
            --line: #e6ece8;
            --white: #fff;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: var(--bg);
            color: var(--text);
        }

        .shell {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 220px;
            background: var(--green);
            color: white;
            padding: 26px 16px;
            flex-shrink: 0;
        }

        .brand {
            font-weight: 700;
            font-size: 17px;
            margin: 0 10px 25px;
        }

        .admin-info {
            padding: 12px;
            margin-bottom: 20px;
            background: #17645a;
            border-radius: 9px;
        }

        .admin-info strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .admin-info span {
            font-size: 11px;
            color: #c5d9d3;
        }

        .nav-label {
            font-size: 11px;
            color: #a9c4bd;
            text-transform: uppercase;
            margin: 22px 10px 8px;
        }

        .nav a {
            display: block;
            color: #dce9e5;
            text-decoration: none;
            padding: 12px;
            border-radius: 8px;
            margin: 4px 0;
            font-size: 13px;
        }

        .nav a:hover,
        .nav a.active {
            background: #17645a;
            color: white;
        }

        .logout-form {
            margin-top: 25px;
            padding: 10px;
            border-top: 1px solid #37665f;
        }

        .logout-btn {
            width: 100%;
            padding: 11px;
            border: 1px solid #6b918a;
            border-radius: 7px;
            background: transparent;
            color: white;
            cursor: pointer;
            font-size: 12px;
        }

        .logout-btn:hover {
            background: #17645a;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 34px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        .topbar h1 {
            font-size: 25px;
            margin: 0 0 6px;
        }

        .sub {
            font-size: 12px;
            color: var(--muted);
        }

        .content {
            max-width: 1250px;
        }

        .card {
            background: white;
            border: 1px solid var(--line);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 18px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 15px;
        }

        .stat small {
            color: var(--muted);
            font-size: 12px;
        }

        .stat strong {
            display: block;
            font-size: 24px;
            margin: 10px 0 4px;
        }

        .grid2 {
            display: grid;
            grid-template-columns: 1.2fr 1fr;
            gap: 18px;
        }

        .section-title {
            font-size: 15px;
            font-weight: 700;
            margin: 0 0 16px;
        }

        .btn {
            display: inline-block;
            border: 0;
            border-radius: 7px;
            padding: 10px 15px;
            background: var(--green2);
            color: white;
            text-decoration: none;
            font-size: 12px;
            cursor: pointer;
        }

        .btn.light {
            background: white;
            color: var(--text);
            border: 1px solid var(--line);
        }

        .btn.danger {
            background: white;
            color: #b34d4d;
            border: 1px solid #efcccc;
        }

        .btn.small {
            padding: 7px 10px;
            font-size: 11px;
        }

        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 15px;
        }

        input,
        select,
        textarea {
            width: 100%;
            border: 1px solid #dce4df;
            border-radius: 7px;
            padding: 10px 11px;
            font: inherit;
            font-size: 12px;
            background: white;
        }

        label {
            display: block;
            font-size: 12px;
            font-weight: 600;
            margin: 0 0 7px;
        }

        .field {
            margin-bottom: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            white-space: nowrap;
        }

        th,
        td {
            text-align: left;
            padding: 13px 10px;
            border-bottom: 1px solid var(--line);
        }

        th {
            color: #718078;
            font-weight: 600;
            background: #fafcfb;
        }

        td {
            color: #34413c;
        }

        .table-wrap {
            overflow-x: auto;
        }

        .pill {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            background: #e5f5ed;
            color: #26805a;
        }

        .pill.warn {
            background: #fff2d9;
            color: #a8751b;
        }

        .pill.red {
            background: #fde9e9;
            color: #b44d4d;
        }

        .pill.blue {
            background: #e8efff;
            color: #5270b5;
        }

        .bars {
            height: 150px;
            display: flex;
            align-items: end;
            gap: 13px;
            padding: 12px 8px 0;
            border-bottom: 1px solid var(--line);
        }

        .bar {
            flex: 1;
            background: #a7d8ce;
            border-radius: 5px 5px 0 0;
            min-height: 20px;
            position: relative;
        }

        .bar:nth-child(6) {
            background: var(--green2);
        }

        .bar span {
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            font-size: 10px;
            color: var(--muted);
            padding-top: 7px;
        }

        .empty {
            padding: 25px;
            text-align: center;
            color: var(--muted);
            font-size: 12px;
        }

        @media(max-width:800px) {
            .sidebar {
                width: 175px;
            }

            .main {
                padding: 22px 16px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .grid2 {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width:560px) {
            .shell {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 15px;
            }

            .brand {
                margin: 0 8px 12px;
            }

            .admin-info {
                margin-bottom: 12px;
            }

            .nav {
                display: flex;
                overflow-x: auto;
                gap: 5px;
            }

            .nav a {
                white-space: nowrap;
            }

            .nav-label {
                display: none;
            }

            .logout-form {
                margin-top: 10px;
            }

            .main {
                padding: 18px 12px;
            }

            .topbar {
                align-items: flex-start;
                gap: 10px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<div class="shell">

    <aside class="sidebar">

        <div class="brand">
            {{ config('app.name', 'SISTEM KOS') }}
        </div>

        {{-- INFORMASI ADMIN --}}
        <div class="admin-info">
            <strong>{{ session('user_name', 'Administrator') }}</strong>
            <span>{{ session('user_email', 'Admin') }}</span>
        </div>

        {{-- NAVIGASI --}}
        <nav class="nav">

            <div class="nav-label">Menu Utama</div>

            <a class="{{ request()->is('admin') ? 'active' : '' }}"
               href="{{ url('/admin') }}">
                Dashboard
            </a>

            <a class="{{ request()->is('admin/kamar*') ? 'active' : '' }}"
               href="{{ url('/admin/kamar') }}">
                Data Kamar
            </a>

            <a class="{{ request()->is('admin/penyewa*') ? 'active' : '' }}"
               href="{{ url('/admin/penyewa') }}">
                Data Penyewa
            </a>

            <a class="{{ request()->is('admin/tagihan*') ? 'active' : '' }}"
               href="{{ url('/admin/tagihan') }}">
                Tagihan
            </a>

            <a class="{{ request()->is('admin/pembayaran*') ? 'active' : '' }}"
               href="{{ url('/admin/pembayaran') }}">
                Pembayaran
            </a>

            <a class="{{ request()->is('admin/keluhan*') ? 'active' : '' }}"
               href="{{ url('/admin/keluhan') }}">
                Keluhan
            </a>

            <a class="{{ request()->is('admin/laporan*') ? 'active' : '' }}"
               href="{{ url('/admin/laporan') }}">
                Laporan
            </a>

        </nav>

        {{-- LOGOUT --}}
        <form action="{{ url('/logout') }}"
              method="POST"
              class="logout-form"
              onsubmit="return confirm('Apakah Anda yakin ingin keluar?')">

            @csrf

            <button type="submit" class="logout-btn">
                Keluar dari Sistem
            </button>

        </form>

    </aside>

    <main class="main">
        <div class="content">
            @yield('content')
        </div>
    </main>

</div>

@stack('scripts')

</body>
</html>
