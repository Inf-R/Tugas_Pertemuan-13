@extends('layouts.app')

@section('title', 'Edit Anggota - ' . $anggota->nama)

@section('content')
<div class="mb-4">
    <h1 class="fw-bold"><i class="bi bi-pencil text-warning me-2"></i>Edit Anggota</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Anggota</a></li>
            <li class="breadcrumb-item active">Edit: {{ $anggota->nama }}</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-warning fw-semibold">
        <i class="bi bi-pencil me-2"></i>Form Edit Anggota
    </div>
    <div class="card-body p-4">
        <form action="{{ route('anggota.update', $anggota->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- Kode Anggota (readonly, tidak berubah saat edit) --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Kode Anggota</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-upc text-warning"></i>
                        </span>
                        <input type="text"
                               name="kode_anggota"
                               class="form-control bg-light @error('kode_anggota') is-invalid @enderror"
                               value="{{ old('kode_anggota', $anggota->kode_anggota) }}"
                               readonly>
                        @error('kode_anggota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        <option value="Aktif"    {{ old('status', $anggota->status) == 'Aktif'    ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status', $anggota->status) == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Nama --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">
                        Nama Lengkap <span class="text-danger">*</span>
                    </label>
                    <input type="text" name="nama"
                           class="form-control @error('nama') is-invalid @enderror"
                           value="{{ old('nama', $anggota->nama) }}">
                    @error('nama')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Email <span class="text-danger">*</span>
                    </label>
                    <input type="email" name="email"
                           class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $anggota->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text" name="telepon"
                           class="form-control @error('telepon') is-invalid @enderror"
                           value="{{ old('telepon', $anggota->telepon) }}">
                    @error('telepon')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Jenis Kelamin --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">
                        Jenis Kelamin <span class="text-danger">*</span>
                    </label>
                    <select name="jenis_kelamin"
                            class="form-select @error('jenis_kelamin') is-invalid @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                    @error('jenis_kelamin')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Lahir --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir"
                           class="form-control @error('tanggal_lahir') is-invalid @enderror"
                           value="{{ old('tanggal_lahir', optional($anggota->tanggal_lahir)->format('Y-m-d')) }}">
                    @error('tanggal_lahir')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pekerjaan --}}
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Pekerjaan</label>
                    <select name="pekerjaan"
                            class="form-select @error('pekerjaan') is-invalid @enderror">
                        <option value="">-- Pilih --</option>
                        <option value="Mahasiswa"  {{ old('pekerjaan', $anggota->pekerjaan) == 'Mahasiswa'  ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="Pegawai"    {{ old('pekerjaan', $anggota->pekerjaan) == 'Pegawai'    ? 'selected' : '' }}>Pegawai</option>
                        <option value="Wiraswasta" {{ old('pekerjaan', $anggota->pekerjaan) == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                        <option value="Lainnya"    {{ old('pekerjaan', $anggota->pekerjaan) == 'Lainnya'    ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('pekerjaan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Tanggal Daftar --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Tanggal Daftar</label>
                    <input type="date" name="tanggal_daftar"
                           class="form-control @error('tanggal_daftar') is-invalid @enderror"
                           value="{{ old('tanggal_daftar', optional($anggota->tanggal_daftar)->format('Y-m-d')) }}">
                    @error('tanggal_daftar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $anggota->alamat) }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-warning">
                    <i class="bi bi-save me-1"></i>Update Anggota
                </button>
                <a href="{{ route('anggota.show', $anggota->id) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
