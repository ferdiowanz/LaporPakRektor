<h2>Edit Cerita</h2>

<form action="{{ route('cerita.update', $cerita->id) }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul</label>
    <input type="text" name="judul" value="{{ $cerita->judul }}">

    <label>Isi Cerita</label>
    <textarea name="isi">{{ $cerita->isi }}</textarea>

    <button type="submit">Update</button>
</form>
