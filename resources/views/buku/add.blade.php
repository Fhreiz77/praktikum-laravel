<body>
    <div>
        <a href="{{ route('buku.index') }}">Buku</a>
    </div>

    <div>
        <form action="{{ route('buku.save') }}" method="POST">
            @csrf

            <h2>ID Buku :</h2>
            <input type="text" name="id_buku" required>
            <br/>

            <h2>Kode Buku :</h2>
            <input type="text" name="kode_buku" required>
            <br/>

            <h2>Judul :</h2>
            <input type="text" name="judul" required>
            <br/>

            <h2>Penulis :</h2>
            <input type="text" name="penulis" required>
            <br/>

            <h2>Penerbit :</h2>
            <input type="text" name="penerbit" required>
            <br/>

            <h2>Tahun Terbit :</h2>
            <input type="number" name="tahun_terbit" required>
            <br/>

            <h2>ISBN :</h2>
            <input type="text" name="isbn" required>
            <br/>

            <h2>Jumlah Total :</h2>
            <input type="number" name="jumlah_total" required>
            <br/>

            <h2>Jumlah Tersedia :</h2>
            <input type="number" name="jumlah_tersedia" required>
            <br/>

            <h2>Kategori :</h2>
            <input type="number" name="kategori_id" required>
            <br/>

            <button type="submit">Save Data</button>
        </form>
    </div>
</body>
