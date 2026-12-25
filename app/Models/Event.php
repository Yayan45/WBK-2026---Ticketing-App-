<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'deskripsi',
        'tanggal_waktu',
        'lokasi',
        'kategori_id',
        'gambar',
    ];

    protected $casts = [
        'tanggal_waktu' => 'datetime',
    ];

    /**
     * URL gambar siap pakai: $event->gambar_url
     * - kosong        -> gambar default
     * - URL penuh     -> dipakai apa adanya
     * - nama file     -> public/images/events/{nama file}
     */
    protected function gambarUrl(): Attribute
    {
        return Attribute::get(function () {
            if ($this->gambar && filter_var($this->gambar, FILTER_VALIDATE_URL)) {
                return $this->gambar;
            }

            $path = 'images/events/' . $this->gambar;

            if ($this->gambar && file_exists(public_path($path))) {
                return asset($path);
            }

            return asset('images/konser.jpeg');
        });
    }

    public function tikets()
    {
        return $this->hasMany(Tiket::class);
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}