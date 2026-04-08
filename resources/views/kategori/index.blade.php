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
        <a href="{{ route('kategori.index') }}">Kategori</a>
    </div>

    <div>
        <h3>TABLE Kategori :</h3>
        <form action="{{ route('kategori.add') }}">
            <input type="submit" value="Add Data">
        </form>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Kategori</th>
                <th>Nama Kategori</th>
                <th>Deskripsi</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($kategori as $s)
                <tr>
                    <td>{{ $s->id_kategori }}</td>
                    <td>{{ $s->nama_kategori }}</td>
                    <td>{{ $s->deskripsi }}</td>
                    <td>
                        <div style="display: flex; gap: 8px;">
                            <a href="{{ route('kategori.edit', $s->id) }}">
                                <button>Edit</button>
                            </a>
                            <form action="{{ route('kategori.delete', $s->id) }}" method="POST"
                                onsubmit="return confirm('Yakin hapus: {{ $s->nama_kategori }}?')">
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
