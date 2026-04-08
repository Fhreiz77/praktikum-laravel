<body>
    <div class="TopBar">
        <a href="{{ route('kategori.index') }}">kategori</a>
    </div>

    <div>
        <a href="{{ route('kategori.index') }}"><i></i></a>
        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            @method('PUT')
            <h2>ID kategori : </h2>
            <input type="text" name="id_kategori" required readonly
                value="{{ old('id_kategori', $kategori->id_kategori) }}">
            <br />

            <h2>Nama Kategori :</h2>
            <select name="kategori_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" {{ $buku->kategori_id == $k->id ? 'selected' : '' }}>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <br />

            <h2>Deskripsi :</h2>
            <input type="text" name="deskripsi" required value="{{ old('deskripsi', $kategori->deskripsi) }}">
            <br />
            <button type="submit">Save Data</button>
        </form>
    </div>
</body>
