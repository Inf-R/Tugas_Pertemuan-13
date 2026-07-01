<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom yang dibutuhkan untuk Tugas Pertemuan 13:
     * kode_anggota (auto-generate), tanggal_lahir, pekerjaan, tanggal_daftar.
     */
    public function up(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->string('kode_anggota', 20)->nullable()->unique()->after('id');
            $table->date('tanggal_lahir')->nullable()->after('alamat');
            $table->string('pekerjaan', 100)->nullable()->after('jenis_kelamin');
            $table->date('tanggal_daftar')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('anggota', function (Blueprint $table) {
            $table->dropColumn(['kode_anggota', 'tanggal_lahir', 'pekerjaan', 'tanggal_daftar']);
        });
    }
};
