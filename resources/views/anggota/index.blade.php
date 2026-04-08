<style>
    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
        background: #31363F;
        color: #F4F4F4;
    }
    th, td {
        padding: 10px 14px;
        text-align: left;
        border: 1px solid #F4F4F4;
    }
    thead {
        background-color: #00ADB5;
        color: #F4F4F4;
        font-weight: 500;
    }
    tr:hover td {
        background-color: #3d4450;
    }
</style>

<body>
    <div>
        <a href="{{ route('anggota.index') }}">Anggota</a>
    </div>

    <div>
        <h3>TABLE Anggota :</h3>
        <form action="{{ route('anggota.add') }}">
            <input type="submit" value="Add Data">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>Kode Anggota</th>
                <th>ID Anggota</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>No HP</th>
                <th>Email</th>
                <th>Tanggal Daftar</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($anggota as $s)
                <tr>
                    <td>{{ $s->kode_anggota }}</td>
                    <td>{{ $s->id_anggota }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->alamat }}</td>
                    <td>{{ $s->no_hp }}</td>
                    <td>{{ $s->email }}</td>
                    <td>{{ $s->tanggal_daftar }}</td>
                    <td>
                        @if ($s->status == 'aktif')
                            <span style="padding: 2px 10px; background:#d1fae5; color:#065f46; border-radius:999px; font-size:12px;">Aktif</span>
                        @else
                            <span style="padding: 2px 10px; background:#fee2e2; color:#991b1b; border-radius:999px; font-size:12px;">Non Aktif</span>
                        @endif
                    </td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('anggota.edit', $s->id) }}">
                                <button>Edit</button>
                            </a>
                            <form action="{{ route('anggota.delete', $s->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus: {{ $s->kode_anggota }}?')">
                                @csrf
                                @method('DELETE')
                                <button>Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
