<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [
        'kode_anggota',
        'nama',
        'email',
        'telepon',
        'alamat',
        'tanggal_lahir',
        'jenis_kelamin',
        'pekerjaan',
        'status',
        'tanggal_daftar',
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date',
        'tanggal_daftar' => 'date',
    ];

    // =========================================================
    // ACCESSORS
    // =========================================================

    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'Aktif'
            ? '<span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Aktif</span>'
            : '<span class="badge bg-secondary"><i class="bi bi-x-circle me-1"></i>Nonaktif</span>';
    }

    public function getKategoriUsiaAttribute(): string
    {
        if (!$this->tanggal_lahir) return '-';
        $umur = Carbon::parse($this->tanggal_lahir)->age;
        if ($umur < 20) return 'Remaja';
        if ($umur <= 50) return 'Dewasa';
        return 'Senior';
    }

    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir
            ? Carbon::parse($this->tanggal_lahir)->age
            : 0;
    }

    // =========================================================
    // SCOPES
    // =========================================================

    public function scopeJenisKelamin(Builder $query, string $jk): Builder
    {
        return $query->where('jenis_kelamin', $jk);
    }

    public function scopeTerdaftarBulanIni(Builder $query): Builder
    {
        return $query->whereMonth('created_at', Carbon::now()->month)
                     ->whereYear('created_at',  Carbon::now()->year);
    }
}
