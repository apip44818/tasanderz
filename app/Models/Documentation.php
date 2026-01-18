<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Kegiatan;
use App\Models\DocumentationImage;

class Documentation extends Model
{
    use HasFactory;

    protected $table = 'documentation';

    protected $fillable = [
        'tahun',
        'deskripsi',
        'id_kegiatan',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class, 'id_kegiatan');
    }

    // Relasi ke tabel documentation_images
    public function images()
    {
        return $this->hasMany(DocumentationImage::class, 'documentation_id');
    }
}
