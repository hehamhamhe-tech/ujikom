@extends('layouts.app')

@section('title', 'Kelola Member')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Kelola Member</h2>
    <a href="{{ route('admin.daftarmember.create') }}" class="btn btn-primary">+ Tambah Member</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($members as $member)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $member->NamaPelanggan ?? 'N/A' }}</td>
                        <td>{{ $member->NomorTelepon ?? 'N/A' }}</td>
                        <td>{{ Str::limit($member->Alamat ?? 'N/A', 30) }}</td>
                        <td>
                            <a href="{{ route('admin.daftarmember.edit', $member->PelangganID) }}" class="btn btn-sm btn-warning">Edit</a>
                            
                            <form action="{{ route('admin.daftarmember.destroy', $member->PelangganID) }}" method="POST" style="display:inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus member ini?')">Hapus</button>
                            </form>
                           
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

{{ $members->links() }}
@endsection
