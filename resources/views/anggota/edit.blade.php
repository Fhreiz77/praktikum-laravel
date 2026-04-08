<body>
    <div class="TopBar">
        {{-- <a href="{{route('pembelian.index')}}">Pembelian</a>
    <a href="{{route('pembeli.index')}}">Pembeli</a> --}}
        <a href="{{ route('anggota.index') }}">anggota</a>
    </div>

    <div>
        <a href="{{ route('anggota.index') }}"><i></i></a>
        <a href="{{ route('anggota.update', $anggota->id) }}" method="POST">
            @csrf
            @method('PUT')
            <h2>ID anggota : </h2>
            <input type="text" name="id_anggota" required readonly
                value="{{ old('id_anggota', $anggota->id_anggota) }}">
            <br />

            <h2>Kode anggota: </h2>
            <input type="text" name="kode_anggota" required readonly
                value="{{ old('kode_anggota', $anggota->kode_anggota) }}">
            <br />

            <h2>Nama : </h2>
            <input type="text" name="nama" required value="{{ old('nama', $anggota->nama) }}">
            <br />

            <h2>Alamat : </h2>
            <input type = "text" name="alamat" required value="{{ old('alamat', $anggota->alamat) }}">
            <br />

            <h2>No Hp : </h2>
            <input type = "text" name="no_hp" required value="{{ old('no_hp', $anggota->no_hp) }}">
            <br />

            <h2>Email : </h2>
            <input type = "text" name="email" required value="{{ old('email', $anggota->email) }}">
            <br />

            <h2>Tanggal Daftar :</h2>
            <input type="date" name="tanggal_daftar" required
                value="{{ old('tanggal_daftar', $anggota->tanggal_daftar) }}">
            <br />

            <h2>Status :</h2>
            <input type="select" name="status" required value="{{ old('status', $anggota->status) }}">
            <br />

            <button type="submit">Save Data</button>
        </a>
    </div>
</body>
