<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Documentation;


class Kegiatan extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika tidak sesuai dengan konvensi Laravel
    protected $table = 'kegiatan'; // Nama tabel harus 'kegiatan'

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    // Relasi dengan dokumentasi (bisa diakses menggunakan 'documentations')
    public function documentations()
    {
        return $this->hasMany(Documentation::class, 'id_kegiatan');
    }
}
