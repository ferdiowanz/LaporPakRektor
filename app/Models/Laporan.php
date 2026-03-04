<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Laporan extends Model
{ 
      protected $fillable = [
        'user_id',
        'nama_pelapor',
        'fakultas_pelapor',
        'jurusan_pelapor',
        'nama_pelaku',
        'status_pelaku',
        'jenis_laporan',
        'deskripsi',
        'bukti_file',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
