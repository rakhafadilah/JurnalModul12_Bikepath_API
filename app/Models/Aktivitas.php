<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aktivitas extends Model
{
    protected $table = 'aktivitas';

    protected $fillable = [
        'user_id', 'jalur_sepeda_id', 'judul', 'tanggal', 'durasi_menit',
        'jarak_km', 'kecepatan_rata', 'catatan', 'bukti_path', 'bukti_name',
    ];

    protected $hidden = ['bukti_path'];

    protected $appends = ['bukti_url'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date:Y-m-d',
            'durasi_menit' => 'integer',
            'jarak_km' => 'float',
            'kecepatan_rata' => 'float',
        ];
    }

    public function jalur()
    {
        return $this->belongsTo(JalurSepeda::class, 'jalur_sepeda_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getBuktiUrlAttribute(): ?string
    {
        return $this->bukti_path ? url("/api/aktivitas/{$this->id}/bukti") : null;
    }
}
