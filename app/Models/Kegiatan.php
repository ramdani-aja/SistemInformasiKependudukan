<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $fillable = [
        'user_id',
        'nama',
        'deskripsi',
        'tanggal',
        'lokasi',
        'foto',
        'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublishedInDisplayOrder(Builder $query, ?string $today = null): Builder
    {
        $today ??= now(config('app.timezone'))->toDateString();

        return $query
            ->where('status', 'published')
        // Kegiatan mendatang ditampilkan lebih dahulu
            ->orderByRaw('tanggal < ?', [$today])
        // Kegiatan mendatang: tanggal terdekat dahulu
            ->orderByRaw('CASE WHEN tanggal >= ? THEN tanggal END ASC', [$today])
        // Kegiatan yang lewat: tanggal terbaru dahulu
            ->orderByRaw('CASE WHEN tanggal < ? THEN tanggal END DESC', [$today])
        // Jika tanggal sama, ID terbesar dahulu
            ->orderByDesc('id');
    }
}
