<h2>{{ $cerita->judul }}</h2>

<p>{{ $cerita->isi }}</p>

<small>Ditulis oleh: {{ $cerita->user->name ?? 'User tidak ditemukan' }}</small>

<br><br>
<a href="{{ route('cerita.index') }}">Kembali</a>
