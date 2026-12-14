<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    use HasFactory;

    public const HARI = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    protected $table = 'menus';

    protected $fillable = [
        'kantin_id',
        'kategori_id',
        'nama_menu',
        'deskripsi',
        'harga',
        'stok',
        'foto',
        'tersedia',
        'hari_tersedia',
    ];

    protected function casts(): array
    {
        return [
            'tersedia' => 'boolean',
            'harga' => 'integer',
            'stok' => 'integer',
        ];
    }

    public function kantin(): BelongsTo
    {
        return $this->belongsTo(Kantin::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    // Nama hari ini dalam bahasa Indonesia (waktu WIB)
    public static function hariIni(): string
    {
        return self::HARI[now('Asia/Jakarta')->dayOfWeekIso - 1];
    }

    // Daftar hari menu dijual. Kalau kosong berarti setiap hari.
    public function daftarHari(): array
    {
        return $this->hari_tersedia ? explode(',', $this->hari_tersedia) : self::HARI;
    }

    // Apakah menu bisa dipesan pada hari tertentu (default hari ini)
    public function adaPadaHari(?string $hari = null): bool
    {
        return $this->tersedia
            && $this->stok > 0
            && in_array($hari ?? self::hariIni(), $this->daftarHari());
    }
}