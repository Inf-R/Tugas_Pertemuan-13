<?php

namespace App\Http\Controllers;

use App\Exports\AnggotaExport;
use App\Models\Anggota;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class AnggotaController extends Controller
{
    // =========================================================
    // Tugas 1: Auto-Generate Kode Anggota
    // =========================================================

    /**
     * Generate kode anggota otomatis: AGT-[TAHUN]-[NOMOR_URUT]
     * Contoh: AGT-2026-001
     */
    private function generateKodeAnggota(): string
    {
        $tahun       = date('Y');
        $lastAnggota = Anggota::whereYear('created_at', $tahun)
                               ->orderBy('kode_anggota', 'desc')
                               ->first();

        if ($lastAnggota && $lastAnggota->kode_anggota) {
            $lastNumber = intval(substr($lastAnggota->kode_anggota, -3));
            $newNumber  = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return 'AGT-' . $tahun . '-' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }

    // =========================================================
    // Resource Methods
    // =========================================================

    public function index()
    {
        $anggotas        = Anggota::latest()->get();
        $totalAnggota    = Anggota::count();
        $anggotaAktif    = Anggota::where('status', 'Aktif')->count();
        $anggotaNonaktif = Anggota::where('status', 'Nonaktif')->count();

        return view('anggota.index', compact(
            'anggotas',
            'totalAnggota',
            'anggotaAktif',
            'anggotaNonaktif'
        ));
    }

    /**
     * Tugas 1: Kirim kode anggota yang sudah di-generate ke view.
     */
    public function create()
    {
        $kodeAnggota = $this->generateKodeAnggota();
        return view('anggota.create', compact('kodeAnggota'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_anggota'   => ['required', 'string', 'max:20', 'unique:anggota,kode_anggota'],
            'nama'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'unique:anggota,email'],
            'telepon'        => ['nullable', 'string', 'max:20'],
            'alamat'         => ['nullable', 'string'],
            'tanggal_lahir'  => ['nullable', 'date'],
            'jenis_kelamin'  => ['required', 'in:Laki-laki,Perempuan'],
            'pekerjaan'      => ['nullable', 'string', 'max:100'],
            'status'         => ['required', 'in:Aktif,Nonaktif'],
            'tanggal_daftar' => ['nullable', 'date'],
        ], [
            'kode_anggota.required'  => 'Kode anggota wajib diisi.',
            'kode_anggota.unique'    => 'Kode anggota sudah digunakan.',
            'nama.required'          => 'Nama anggota wajib diisi.',
            'email.required'         => 'Email wajib diisi.',
            'email.email'            => 'Format email tidak valid.',
            'email.unique'           => 'Email sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'status.required'        => 'Status anggota wajib dipilih.',
        ]);

        Anggota::create($request->all());

        return redirect()->route('anggota.index')
                         ->with('success', 'Anggota berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.show', compact('anggota'));
    }

    public function edit(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        return view('anggota.edit', compact('anggota'));
    }

    public function update(Request $request, string $id)
    {
        $anggota = Anggota::findOrFail($id);

        $request->validate([
            'kode_anggota'   => ['required', 'string', 'max:20', 'unique:anggota,kode_anggota,' . $id],
            'nama'           => ['required', 'string', 'max:255'],
            'email'          => ['required', 'email', 'unique:anggota,email,' . $id],
            'telepon'        => ['nullable', 'string', 'max:20'],
            'alamat'         => ['nullable', 'string'],
            'tanggal_lahir'  => ['nullable', 'date'],
            'jenis_kelamin'  => ['required', 'in:Laki-laki,Perempuan'],
            'pekerjaan'      => ['nullable', 'string', 'max:100'],
            'status'         => ['required', 'in:Aktif,Nonaktif'],
            'tanggal_daftar' => ['nullable', 'date'],
        ]);

        $anggota->update($request->all());

        return redirect()->route('anggota.index')
                         ->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $anggota = Anggota::findOrFail($id);
        $anggota->delete();

        return redirect()->route('anggota.index')
                         ->with('success', 'Anggota berhasil dihapus!');
    }

    // =========================================================
    // Tugas 2: Export ke Excel
    // =========================================================

    public function export()
    {
        return Excel::download(
            new AnggotaExport,
            'anggota_' . date('Y-m-d_His') . '.xlsx'
        );
    }

    // =========================================================
    // Tugas 3: Advanced Search & Filter
    // =========================================================

    public function search(Request $request)
    {
        $query = Anggota::query();

        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama',    'like', "%{$keyword}%")
                  ->orWhere('email',   'like', "%{$keyword}%")
                  ->orWhere('telepon', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('pekerjaan')) {
            $query->where('pekerjaan', $request->pekerjaan);
        }

        $anggotas        = $query->latest()->get();
        $totalAnggota    = $anggotas->count();
        $anggotaAktif    = $anggotas->where('status', 'Aktif')->count();
        $anggotaNonaktif = $anggotas->where('status', 'Nonaktif')->count();

        return view('anggota.index', compact(
            'anggotas',
            'totalAnggota',
            'anggotaAktif',
            'anggotaNonaktif'
        ));
    }
}
