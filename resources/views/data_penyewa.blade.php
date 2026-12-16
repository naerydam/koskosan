 @extends('layout_admin')

@section('title', 'Data Penyewa')

@section('content')

<header class="topbar">
    <div>
        <h1>Data Penyewa</h1>
        <div class="sub">Kelola seluruh data penghuni kos</div>
    </div>

    <a href="{{ url('/registrasi') }}" class="btn">+ Tambah Penyewa</a>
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

<div class="card">

    <div class="toolbar">
        <div>
            <h3 class="section-title">Daftar Penyewa</h3>
            <div class="sub">
                Informasi penyewa yang terdaftar di database
            </div>
        </div>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Penyewa</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($penyewa ?? [] as $data)

                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $data->nama_lengkap }}</td>

                        <td>{{ $data->username }}</td>

                        <td>{{ $data->email }}</td>

                        <td>{{ $data->nomor_telepon }}</td>

                        <td>{{ $data->alamat }}</td>

                        <td>
                            <div style="display: flex; gap: 6px; flex-wrap: wrap;">

                                <a href="{{ url('/admin/penyewa/'.$data->id.'/edit') }}"
                                   class="btn small">
                                    Edit
                                </a>

                                <form action="{{ url('/admin/penyewa/'.$data->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus data penyewa ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn small"
                                            style="background: #dc3545; color: white; border: none;">
                                        Hapus
                                    </button>

                                </form>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7" style="text-align: center; padding: 25px;">
                            Belum ada data penyewa.
                        </td>
                    </tr>

                @endforelse
            </tbody>
        </table>
    </div>

</div>

@endsection