<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JalurSepeda extends Model
{
    protected $table = 'jalur_sepeda';

    protected $fillable = [
        'nama', 'kota', 'titik_awal', 'titik_akhir', 'jarak_km',
        'tingkat_kesulitan', 'deskripsi', 'foto_path', 'foto_name',
    ];

    protected $hidden = ['foto_path'];

    protected $appends = ['foto_url'];

    protected function casts(): array
    {
        return ['jarak_km' => 'float'];
    }

    public function aktivitas()
    {
        return $this->hasMany(Aktivitas::class, 'jalur_sepeda_id');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto_path ? url("/api/jalur/{$this->id}/foto") : null;
    }
}
