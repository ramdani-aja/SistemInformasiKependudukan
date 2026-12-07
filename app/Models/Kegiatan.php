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

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublishedInDisplayOrder(Builder $query, ?string $today = null): Builder
    {
        $today ??= now(config('app.timezone'))->toDateString();

        return $query
            ->where('status', 'published')
            ->orderByRaw('CASE WHEN tanggal >= ? THEN 0 ELSE 1 END', [$today])
            ->orderByRaw('CASE WHEN tanggal >= ? THEN tanggal END ASC', [$today])
            ->orderByRaw('CASE WHEN tanggal < ? THEN tanggal END DESC', [$today])
            ->orderByDesc('id');
    }
}
