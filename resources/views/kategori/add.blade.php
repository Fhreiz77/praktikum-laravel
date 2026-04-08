<body>
    <div class="InputDataForm">
        <a href="{{ route('kategori.index') }}"></a>

        <div class="flex mx-auto items-center">
            <form action="{{ route('kategori.save') }}" method="POST">
                @csrf
                <h2>Kategori :</h2>
                <select name="kategori_id" required>
                    <option value="">-Pilih Kategori-</option>
                    @foreach ($kategori as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                    @endforeach
                </select>
                <br />
                <h2>Nama Kategori :</h2>
                <input type="text" name="nama_kategori" required>
                <br />
                <h2>Deskripsi :</h2>
                <input type="text" name="deskripsi" required>
                <br />
                <button type="submit">Save Data</button>
            </form>
        </div>

    </div>
</body>
