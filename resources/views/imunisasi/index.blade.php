@extends('layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="{{ url('imunisasi/create') }}" class="btn btn-success">Tambah</a>
        </div>
        <div class="col-12 mt-4">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Anak</th>
                        <th>Nama Ibu</th>
                        <th>NIK</th>
                        <th>Gender</th>
                        <th>Alamat</th>
                        <th>Jadwal</th>
                        <th>Jenis Imunisasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($imunisasis as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->nama_ibu }}</td>
                        <td>{{ $item->nik }}</td>
                        <td>{{ $item->gender }}</td>
                        <td>{{ $item->alamat }}</td>
                        <td>{{ $item->jadwal }}</td>
                        <td>{{ $item->jenis?->jenis }}</td>
                        @if (in_array(Auth::user()->role, ['ADMIN', 'DOKTER']))
                        <td>
                            <a href="{{ url('imunisasi', $item->id) }}/edit" class="btn btn-primary">Edit</a>
                            <form action="{{ url('imunisasi', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-2">Data Belum Tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
