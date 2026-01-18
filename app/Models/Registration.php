<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $fillable = [
        'nama', 'no_wa', 'jenis_kegiatan', 'tgl_pengajuan', 'status',
    ];
}
