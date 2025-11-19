@extends('layouts.admin')
@section('content')
    <div class="row">
        <div class="col-12">
            <a href="{{ url('konsul/create') }}" class="btn btn-success">Tambah</a>
        </div>
        <div class="col-12 mt-4">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Umur</th>
                        <th>No Telp</th>
                        <th>Keluhan</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($konsuls as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->usia }}</td>
                            <td>{{ $item->notelp }}</td>
                            <td>{{ $item->keluhan }}</td>
                            <td>{{ $item->jadwal }}</td>
                            @if (in_array(Auth::user()->role, ['ADMIN', 'DOKTER']))
                            <td>
                                    <a href="{{ url('konsul', $item->id) }}/edit" class="btn btn-primary">Edit</a>
                                    <form action="{{ route('konsul.destroy', $item->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger"
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                    </form>
                                </td>
                                @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-2">Data Belum Tersedia</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
