<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'created_by', 'judul', 'slug', 'deskripsi', 'pembicara',
        'lokasi_atau_link', 'tipe', 'tanggal_mulai', 'tanggal_selesai',
        'kuota', 'status', 'banner',
    ];

    protected $casts = [
        'tanggal_mulai' => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function getSisaKuotaAttribute(): int
    {
        $terdaftar = $this->registrations()->where('status_pendaftaran', 'terdaftar')->count();
        return max(0, $this->kuota - $terdaftar);
    }
}