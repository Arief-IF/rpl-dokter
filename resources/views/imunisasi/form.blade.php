@extends('layouts.admin')
@section('content')
    <form method="post" action="{{ $imunisasi->id ? url('imunisasi', $imunisasi->id) : url('imunisasi') }}">
        @if ($imunisasi->id)
            @method('PUT')
        @else
            @method('POST')
        @endif
        @csrf
        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Nama Anak</label>
                <input type="text" name="nama" value="{{ old('nama') ?? $imunisasi->nama }}"
                    class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama Ibu</label>
                <input type="text" name="nama_ibu" value="{{ old('nama_ibu') ?? $imunisasi->nama_ibu }}"
                    class="form-control @error('nama_ibu') is-invalid @enderror">
                @error('nama_ibu')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">NIK Anak</label>
                <input type="number" name="nik" value="{{ old('nik') ?? $imunisasi->nik }}"
                    class="form-control @error('nik') is-invalid @enderror">
                @error('nik')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-control @error('gender') is-invalid @enderror">
                    <option value="">-- Pilih Gender --</option>
                    <option value="Laki-laki" {{ (old('gender') ?? $imunisasi->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ (old('gender') ?? $imunisasi->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('gender')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat') ?? $imunisasi->alamat }}</textarea>
                @error('alamat')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jadwal</label>
                <input type="date" name="jadwal" value="{{ old('jadwal') ?? $imunisasi->jadwal }}"
                    class="form-control @error('jadwal') is-invalid @enderror">
                @error('jadwal')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jenis Imunisasi</label>
                <select name="id_jenis_imun"
                    class="form-control @error('id_jenis_imun') is-invalid @enderror">
                    @foreach ($jenis as $item)
                        <option {{ $imunisasi->id_jenis_imun == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->jenis }}</option>
                    @endforeach
                </select>
                @error('id_jenis_imun')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-12 text-right mt-3">
            <button class="btn btn-success">Simpan</button>
        </div>
    </form>
@endsection
