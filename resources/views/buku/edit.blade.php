<body>
    <div>
        <a href="{{ route('buku.index') }}">Buku</a>
    </div>

    <div>
        <form action="{{ route('buku.update', $buku->id) }}" method="POST">
            @csrf
            @method('PUT')

            <h2>ID Buku :</h2>
            <input type="text" name="id_buku" required readonly
                value="{{ old('id_buku', $buku->id_buku) }}">
            <br/>

            <h2>Kode Buku :</h2>
            <input type="text" name="kode_buku" required
                value="{{ old('kode_buku', $buku->kode_buku) }}">
            <br/>

            <h2>Judul :</h2>
            <input type="text" name="judul" required
                value="{{ old('judul', $buku->judul) }}">
            <br/>

            <h2>Penulis :</h2>
            <input type="text" name="penulis" required
                value="{{ old('penulis', $buku->penulis) }}">
            <br/>

            <h2>Penerbit :</h2>
            <input type="text" name="penerbit" required
                value="{{ old('penerbit', $buku->penerbit) }}">
            <br/>

            <h2>Tahun Terbit :</h2>
            <input type="number" name="tahun_terbit" required
                value="{{ old('tahun_terbit', $buku->tahun_terbit) }}">
            <br/>

            <h2>ISBN :</h2>
            <input type="text" name="isbn" required
                value="{{ old('isbn', $buku->isbn) }}">
            <br/>

            <h2>Jumlah Total :</h2>
            <input type="number" name="jumlah_total" required
                value="{{ old('jumlah_total', $buku->jumlah_total) }}">
            <br/>

            <h2>Jumlah Tersedia :</h2>
            <input type="number" name="jumlah_tersedia" required
                value="{{ old('jumlah_tersedia', $buku->jumlah_tersedia) }}">
            <br/>

            <h2>Kategori :</h2>
            <input type="number" name="kategori_id" required
                value="{{ old('kategori_id', $buku->kategori_id) }}">
            <br/>

            <button type="submit">Update Data</button>
        </form>
    </div>
</body>
