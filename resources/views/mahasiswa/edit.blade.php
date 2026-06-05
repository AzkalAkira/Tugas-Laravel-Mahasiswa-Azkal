<h2>Edit Data Mahasiswa</h2>

<form action="/mahasiswa/update/{{ $data->id }}" method="POST">

    @csrf

    <label>NPM</label>
    <br>
    <input type="text" name="npm" value="{{ $data->npm }}">
    <br><br>

    <label>Nama Mahasiswa</label>
    <br>
    <input type="text" name="nama" value="{{ $data->nama }}">
    <br><br>

    <button type="submit">
        Update
    </button>

</form>

<br>

<button type="button" onclick="window.location.href='/mahasiswa'">
    Kembali
</button>