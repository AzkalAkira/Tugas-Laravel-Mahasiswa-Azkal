<h2>Data Mahasiswa</h2>
<style>
button{
    padding: 5px 10px;
    cursor: pointer;
}
</style>

<button onclick="window.location.href='/mahasiswa/create'">
    Tambah Mahasiswa
</button>
<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>NPM</th>
        <th>Nama</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $m)
    <tr>
        <td>{{ $m->id }}</td>
        <td>{{ $m->npm }}</td>
        <td>{{ $m->nama }}</td>
        <td>
            <button onclick="window.location.href='/mahasiswa/edit/{{ $m->id }}'">
                Edit
            </button>

            <form action="/mahasiswa/delete/{{ $m->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit">
                    Hapus
                </button>
            </form>
        </td>
    </tr>
    @endforeach

</table>