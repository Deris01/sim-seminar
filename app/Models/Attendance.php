<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'registration_id', 'verified_by', 'waktu_hadir', 'status_kehadiran', 'nomor_sertifikat',
    ];

    protected $casts = [
        'waktu_hadir' => 'datetime',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}