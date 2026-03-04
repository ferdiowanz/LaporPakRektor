<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LaporanController extends Controller
{
    public function create()
    {
        return view('laporan.create');
    }

    public function store(Request $request)
    {   
        request()->validate([
            'nama_pelapor' => 'required|string|max:255',
            'fakultas_pelapor' => 'required|string|max:255',
            'jurusan_pelapor' => 'required|string|max:255',
            'nama_pelaku' => 'required|string|max:255',
            'status_pelaku' => 'required|string|max:255',
            'jenis_laporan' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'bukti_file' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
        $data = $request->all();
        $data['user_id'] = Auth::id();
        if ($request->hasFile('bukti_file')) {
            $file = $request->file('bukti_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/bukti', $filename);
            $data['bukti_file'] = 'bukti/' . $filename;
        
        }
        Laporan::create($data);
        return redirect()->route('laporan.create')->with('success', 'Laporan berhasil dikirim!');}
        
        public function index()
        {
            $laporans = Laporan::where('user_id', Auth::id())->get();
            return view('laporan.index', compact('laporans'));
        }
        
}