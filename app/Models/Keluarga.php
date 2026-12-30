<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Keluarga extends Model
{
    protected $table = 'keluarga';

    protected $fillable = [
        'rumah_id',
        'no_kk',
        'nama_kk',
        'dokumen_kk',
        'status_pendataan',
        'catatan_admin',
    ];

    public function rumah()
    {
        return $this->belongsTo(Rumah::class);
    }

    public function warga()
    {
        return $this->hasMany(Warga::class);
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function akun(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
