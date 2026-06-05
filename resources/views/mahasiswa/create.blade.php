<h2>Tambah Data Mahasiswa</h2>
<style>
button{
    padding: 5px 10px;
    margin-right: 5px;
    cursor: pointer;
}
</style>

<form action="/mahasiswa/store" method="POST">

    @csrf

    <label>NPM</label>
    <br>
    <input type="text" name="npm">
    <br><br>

    <label>Nama Mahasiswa</label>
    <br>
    <input type="text" name="nama">
    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

<br>

<button type="button" onclick="window.location.href='/mahasiswa'">
    Kembali
</button>