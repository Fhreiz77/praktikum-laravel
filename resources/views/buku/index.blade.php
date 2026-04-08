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
        <a href="{{ route('buku.index') }}">Buku</a>
    </div>

    <div>
        <h3>TABLE Buku :</h3>
        <form action="{{ route('buku.add') }}">
            <input type="submit" value="Add Data">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Buku</th>
                <th>Kode Buku</th>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Penerbit</th>
                <th>Tahun Terbit</th>
                <th>ISBN</th>
                <th>Jumlah Total</th>
                <th>Jumlah Tersedia</th>
                <th>Kategori</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($buku as $s)
                <tr>
                    <td>{{ $s->id_buku }}</td>
                    <td>{{ $s->kode_buku }}</td>
                    <td>{{ $s->judul }}</td>
                    <td>{{ $s->penulis }}</td>
                    <td>{{ $s->penerbit }}</td>
                    <td>{{ $s->tahun_terbit }}</td>
                    <td>{{ $s->isbn }}</td>
                    <td>{{ $s->jumlah_total }}</td>
                    <td>{{ $s->jumlah_tersedia }}</td>
                    <td>{{ $s->kategori_id }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('buku.edit', $s->id) }}">
                                <button>Edit</button>
                            </a>
                            <form action="{{ route('buku.delete', $s->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus: {{ $s->judul }}?')">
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
