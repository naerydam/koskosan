<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pembayaran Kos</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 30px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0 0 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #999;
            padding: 10px;
            text-align: left;
            font-size: 13px;
        }

        th {
            background: #e8eee9;
        }

        .total {
            margin-top: 20px;
            text-align: right;
            font-weight: bold;
        }

        .aksi {
            margin-bottom: 20px;
        }

        @media print {
            .aksi {
                display: none;
            }

            body {
                margin: 10px;
            }
        }
    </style>
</head>
<body>

<div class="aksi">
    <button onclick="window.print()">Cetak Laporan</button>
    <button onclick="window.location.href='/admin/laporan'">Kembali</button>
</div>

<div class="header">
    <h2>LAPORAN PEMBAYARAN KOS</h2>
    <p>Sistem Manajemen Kos</p>
    <p>Tanggal Cetak: {{ now()->format('d-m-Y') }}</p>
</div>

<h3>Data Pembayaran</h3>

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
        @php
            $total = 0;
        @endphp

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
                <td>{{ $laporan->status }}</td>
            </tr>

            @if($laporan->status == 'Terverifikasi')
                @php
                    $total += $laporan->jumlah;
                @endphp
            @endif
        @empty
            <tr>
                <td colspan="6" style="text-align:center">
                    Belum ada data pembayaran.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="total">
    Total Pembayaran Terverifikasi:
    Rp {{ number_format($total, 0, ',', '.') }}
</div>

</body>
</html>
