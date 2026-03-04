<h2>Tambah Cerita</h2>

<form action="{{ route('cerita.store') }}" method="POST">
    @csrf

    <label>Judul</label>
    <input type="text" name="judul">

    <label>Isi Cerita</label>
    <textarea name="isi"></textarea>

    <button type="submit">Simpan</button>
</form>
