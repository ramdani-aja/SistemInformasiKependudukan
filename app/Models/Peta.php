<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peta extends Model
{
    protected $table = 'peta';

    protected $fillable = [
        'komplek_id',
        'center_latitude',
        'center_longitude',
        'zoom_level',
        'batas_area',
    ];

    protected function casts(): array
    {
        return [
            'batas_area' => 'array',
        ];
    }

    public function komplek()
    {
        return $this->belongsTo(Komplek::class, 'komplek_id');
    }
}
