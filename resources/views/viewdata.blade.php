@extends('layout_admin')

@section('title', 'View Data Penyewa')

@section('content')

\<header class="topbar">
&#x20;   \<div>
&#x20;       \<h1>Data Penyewa\</h1>
&#x20;       \<div class="sub">Kelola informasi penyewa kos.\</div>
&#x20;   \</div>

```
<a href="{{ url('/registrasi') }}" class="btn">
    + Tambah Penyewa
</a>
```

\</header>

\<div class="card">     \<div class="toolbar">         \<div>             \<span class="pill">                 Total Penyewa: {{ isset($penyewa) ? $penyewa->count() : 0 }}             \</span>         \</div>

```
    <form method="GET" action="{{ url('/admin/penyewa') }}">
        <input
            type="text"
            name="q"
            value="{{ request('q') }}"
            placeholder="Cari nama atau username..."
        >
    </form>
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
            @forelse ($penyewa ?? [] as $data)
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
                            Ubah
                        </a>

                        <form action="{{ url('/admin/penyewa/'.$data->id) }}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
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
                        Belum ada data penyewa.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
```

\</div>
@endsection
