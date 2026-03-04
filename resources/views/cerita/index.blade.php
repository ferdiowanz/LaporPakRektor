(<x-app-layout>)
<h2>Semua Cerita</h2>

<a href="{{ route('cerita.create') }}">Tambah Cerita</a>

@if(session('success'))
    <p style="color: green">{{ session('success') }}</p>
@endif

@foreach($ceritas as $cerita)
    <hr>
    <h3>{{ $cerita->judul }}</h3>
    <p>{{ $cerita->isi }}</p>
    <small>Oleh: {{ $cerita->user->name ?? 'User tidak ditemukan' }}</small>
    <br>

    <a href="{{ route('cerita.show', $cerita->id) }}">Detail</a>

    @if($cerita->user_id == auth()->id())
        | <a href="{{ route('cerita.edit', $cerita->id) }}">Edit</a>

        <form action="{{ route('cerita.destroy', $cerita->id) }}"
              method="POST"
              style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Hapus</button>
        </form>
    @endif
@endforeach
(</x-app-layout>)
