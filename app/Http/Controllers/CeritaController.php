<?php

namespace App\Http\Controllers;

use App\Models\Cerita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CeritaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Tampilkan semua cerita
    public function index()
    {
        $ceritas = Cerita::latest()->with('user')->get();
        return view('cerita.index', compact('ceritas'));
    }

    // Form tambah cerita
    public function create()
    {
        return view('cerita.create');
    }

    // Simpan cerita
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required'
        ]);

        Cerita::create([
            'judul' => $request->judul,
            'isi' => $request->isi,
            'user_id' => Auth::id()
        ]);

        return redirect()->route('cerita.index')
            ->with('success', 'Cerita berhasil ditambahkan!');
    }

    // Detail cerita
    public function show($id)
    {
        $cerita = Cerita::with('user')->findOrFail($id);
        return view('cerita.show', compact('cerita'));
    }

    // Form edit
    public function edit($id)
    {
        $cerita = Cerita::findOrFail($id);

        if ($cerita->user_id !== Auth::id()) {
            abort(403);
        }

        return view('cerita.edit', compact('cerita'));
    }

    // Update cerita
    public function update(Request $request, $id)
    {
        $cerita = Cerita::findOrFail($id);

        if ($cerita->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required'
        ]);

        $cerita->update([
            'judul' => $request->judul,
            'isi' => $request->isi
        ]);

        return redirect()->route('cerita.index')
            ->with('success', 'Cerita berhasil diperbarui!');
    }

    // Hapus cerita
    public function destroy($id)
    {
        $cerita = Cerita::findOrFail($id);

        if ($cerita->user_id !== Auth::id()) {
            abort(403);
        }

        $cerita->delete();

        return redirect()->route('cerita.index')
            ->with('success', 'Cerita berhasil dihapus!');
    }
}
