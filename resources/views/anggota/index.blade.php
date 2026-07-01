@extends('layouts.app')

@section('title', 'Daftar Anggota')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold">
        <i class="bi bi-people text-success me-2"></i>Daftar Anggota
    </h1>
    <div class="d-flex gap-2">
        {{-- Tugas 2: Export Excel --}}
        <a href="{{ route('anggota.export') }}" class="btn btn-success">
            <i class="bi bi-file-excel me-1"></i> Export Excel
        </a>
        <a href="{{ route('anggota.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i> Tambah Anggota
        </a>
    </div>
</div>

{{-- Alert --}}
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Statistik --}}
<div class="row mb-4 g-3">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Total Anggota</p>
                    <h2 class="fw-bold mb-0">{{ $totalAnggota }}</h2>
                </div>
                <i class="bi bi-people-fill text-success" style="font-size:3rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Anggota Aktif</p>
                    <h2 class="fw-bold mb-0 text-success">{{ $anggotaAktif }}</h2>
                </div>
                <i class="bi bi-person-check-fill text-success" style="font-size:3rem;"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1 small">Anggota Nonaktif</p>
                    <h2 class="fw-bold mb-0 text-secondary">{{ $anggotaNonaktif }}</h2>
                </div>
                <i class="bi bi-person-x-fill text-secondary" style="font-size:3rem;"></i>
            </div>
        </div>
    </div>
</div>

{{-- Tugas 3: Form Search & Filter --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <form action="{{ route('anggota.search') }}" method="GET">
            <div class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small fw-semibold mb-1">Kata Kunci</label>
                    <input type="text" name="keyword" class="form-control"
                           placeholder="Cari nama/email/telepon"
                           value="{{ request('keyword') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="">Semua</option>
                        <option value="Laki-laki"  {{ request('jenis_kelamin') == 'Laki-laki'  ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan"  {{ request('jenis_kelamin') == 'Perempuan'  ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="Aktif"    {{ request('status') == 'Aktif'    ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ request('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold mb-1">Pekerjaan</label>
                    <select name="pekerjaan" class="form-select">
                        <option value="">Semua</option>
                        <option value="Mahasiswa"   {{ request('pekerjaan') == 'Mahasiswa'   ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="Pegawai"     {{ request('pekerjaan') == 'Pegawai'     ? 'selected' : '' }}>Pegawai</option>
                        <option value="Wiraswasta"  {{ request('pekerjaan') == 'Wiraswasta'  ? 'selected' : '' }}>Wiraswasta</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                    <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary flex-fill">
                        <i class="bi bi-x me-1"></i>Reset
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Anggota --}}
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Jenis Kelamin</th>
                        <th>Pekerjaan</th>
                        <th>Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($anggotas as $anggota)
                    <tr>
                        <td class="ps-4">{{ $loop->iteration }}</td>
                        <td><code>{{ $anggota->kode_anggota }}</code></td>
                        <td class="fw-semibold">{{ $anggota->nama }}</td>
                        <td><i class="bi bi-envelope me-1 text-muted"></i>{{ $anggota->email }}</td>
                        <td><i class="bi bi-telephone me-1 text-muted"></i>{{ $anggota->telepon ?? '-' }}</td>
                        <td>
                            @if ($anggota->jenis_kelamin == 'Laki-laki')
                                <i class="bi bi-gender-male text-primary me-1"></i>Laki-laki
                            @else
                                <i class="bi bi-gender-female text-danger me-1"></i>Perempuan
                            @endif
                        </td>
                        <td>{{ $anggota->pekerjaan ?? '-' }}</td>
                        <td>{!! $anggota->status_badge !!}</td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="{{ route('anggota.show', $anggota->id) }}"
                                   class="btn btn-sm btn-info text-white" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <a href="{{ route('anggota.edit', $anggota->id) }}"
                                   class="btn btn-sm btn-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('anggota.destroy', $anggota->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-3"></i><br>Tidak ada data anggota
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
