<body>
    <div class="InputDataForm">
        <a href="{{ route('anggota.index') }}"></a>
        <div>
            <form action="{{ route('anggota.save') }}" method="POST">
                @csrf
                <h2>ID anggota : </h2>
                <input type="text" name="id_anggota" required>
                <br />

                <h2>Kode anggota : </h2>
                <input type="text" name="kode_anggota" required>
                <br />

                <h2>Nama : </h2>
                <input type="text" name="nama" required>
                <br />

                <h2>alamat: </h2>
                <input type="text" name="alamat" required>
                <br />

                <h2>No hp : </h2>
                <input type="text" name="no_hp" required>
                <br />

                <h2>email : </h2>
                <input type="email" name="email" required>
                <br />

                <h2>tanggal daftar: </h2>
                <input type="date" name="tanggal_daftar" required>
                <br />

                <h2>status : </h2>
                <select name="status" required>
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Non Aktif</option>
                </select>
                <br />

                <button type="submit">Save Data</button>
            </form>
        </div>

    </div>
</body>
