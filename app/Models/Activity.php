<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'kategori',
        'tanggal',
        'lokasi',
        'deskripsi',
        'gambar',
    ];

    public function getGambarUrlAttribute(): ?string
    {
        if (!$this->gambar) {
            return null;
        }

        $path = $this->gambar;
        if (!Storage::disk('public')->exists($path)) {
            $path = basename($path);
        }

        return Storage::disk('public')->exists($path)
            ? route('uploads.show', ['path' => $path])
            : null;
    }
}
