@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
<div class="mb-4">
    <h1 class="fw-bold"><i class="bi bi-person-plus text-success me-2"></i>Tambah Anggota</h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('anggota.index') }}">Anggota</a></li>
            <li class="breadcrumb-item active">Tambah Anggota</li>
        </ol>
    </nav>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-success text-white fw-semibold">
        <i class="bi bi-person-plus me-2"></i>Form Tambah Anggota
    </div>
    <div class="card-body p-4">
        <form action="{{ route('anggota.store') }}" method="POST">
            @csrf

            <div class="row g-3">

                {{-- Tugas 1: Kode Anggota Auto-Generate (readonly) --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Kode Anggota <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">
                            <i class="bi bi-upc text-success"></i>
                        </span>
                        <input type="text"
                               name="kode_anggota"
                               class="form-control bg-light @error('kode_anggota') is-invalid @enderror"
                               value="{{ old('kode_anggota', $kodeAnggota) }}"
                               readonly>
                        @error('kode_anggota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text text-muted">
                        <i class="bi bi-info-circle me-1"></i>Kode anggota di-generate otomatis
                    </div>
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Status <span class="text-danger">*</span>
                    </label>
                    <select name="status"
                            class="form-select @error('status') is-invalid @enderror">
                        <option value="Aktif"    {{ old('status', 'Aktif') == 'Aktif'    ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ old('status') == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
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
                           value="{{ old('nama') }}"
                           placeholder="Masukkan nama lengkap">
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
                           value="{{ old('email') }}"
                           placeholder="contoh@email.com">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Telepon --}}
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Telepon</label>
                    <input type="text" name="telepon"
                           class="form-control @error('telepon') is-invalid @enderror"
                           value="{{ old('telepon') }}"
                           placeholder="08xxxxxxxxxx">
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
                        <option value="Laki-laki"  {{ old('jenis_kelamin') == 'Laki-laki'  ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan"  {{ old('jenis_kelamin') == 'Perempuan'  ? 'selected' : '' }}>Perempuan</option>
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
                           value="{{ old('tanggal_lahir') }}">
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
                        <option value="Mahasiswa"  {{ old('pekerjaan') == 'Mahasiswa'  ? 'selected' : '' }}>Mahasiswa</option>
                        <option value="Pegawai"    {{ old('pekerjaan') == 'Pegawai'    ? 'selected' : '' }}>Pegawai</option>
                        <option value="Wiraswasta" {{ old('pekerjaan') == 'Wiraswasta' ? 'selected' : '' }}>Wiraswasta</option>
                        <option value="Lainnya"    {{ old('pekerjaan') == 'Lainnya'    ? 'selected' : '' }}>Lainnya</option>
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
                           value="{{ old('tanggal_daftar', date('Y-m-d')) }}">
                    @error('tanggal_daftar')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Alamat --}}
                <div class="col-12">
                    <label class="form-label fw-semibold">Alamat</label>
                    <textarea name="alamat" rows="3"
                              class="form-control @error('alamat') is-invalid @enderror"
                              placeholder="Masukkan alamat lengkap">{{ old('alamat') }}</textarea>
                    @error('alamat')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-success">
                    <i class="bi bi-save me-1"></i>Simpan Anggota
                </button>
                <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i>Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
