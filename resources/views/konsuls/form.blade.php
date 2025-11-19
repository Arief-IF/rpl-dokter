@extends('layouts.admin')
@section('content')
    <form method="post" action="{{ $konsuls->id ? url('konsul', $konsuls->id) : url('konsul') }}">
        @if ($konsuls->id)
            @method('PUT')
        @else
            @method('POST')
        @endif
        @csrf
        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" value="{{ old('nama') ?? $konsuls->nama }}"
                    class="form-control @error('nama') is-invalid @enderror">
                @error('nama')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Umur</label>
                <input type="number" name="usia" value="{{ old('usia') ?? $konsuls->usia }}"
                    class="form-control @error('usia') is-invalid @enderror">
                @error('usia')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">No Telp</label>
                <input type="notelp" name="notelp" value="{{ old('notelp') ?? $konsuls->notelp }}"
                    class="form-control @error('notelp') is-invalid @enderror">
                @error('notelp')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Keluhan</label>
                <input type="text" name="keluhan" value="{{ old('keluhan') ?? $konsuls->keluhan }}"
                    class="form-control @error('keluhan') is-invalid @enderror">
                @error('keluhan')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Jadwal</label>
                <input type="date" name="jadwal" value="{{ old('jadwal') ?? $konsuls->jadwal }}"
                    class="form-control @error('jadwal') is-invalid @enderror">
                @error('jadwal')
                    <span class="text-danger text-sm">{{ $message }}</span>
                @enderror
            </div>
        </div>
        <div class="col-12 text-right">
            <button class="btn btn-success">Simpan</button>
        </div>
    </form>
@endsection
