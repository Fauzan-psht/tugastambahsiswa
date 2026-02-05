<?php

namespace App\Models;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'tbl_siswa';
    public $timestamps = false;

     protected $fillable = [
        'nis',
        'nama',
        'kelas',
        'jk',
        'alamat',
        'no_hp',
     ];

     public function kelas()
     {
        return $this->belongsTo(Kelas::class, 'id_kelas');
     }
}
