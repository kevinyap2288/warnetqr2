@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Manajemen Komputer</h2>

    <!-- Tombol Tambah Komputer -->
    <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createComputerModal">
        Tambah Komputer
    </button>

    <!-- Tabel Komputer -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Nomor PC</th>
                <th>Status</th>
                <th>QR Code</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($computers as $i => $computer)
            <tr>
                <td>{{ $i+1 }}</td>
                <td>{{ $computer->nomor_pc }}</td>
                <td>
                    <span class="badge {{ $computer->status == 'aktif' ? 'bg-success' : 'bg-secondary' }}">
                        {{ ucfirst($computer->status) }}
                    </span>
                </td>
                <td>
    @if($computer->qr_code)
        <img src="{{ asset('storage/qrcodes/'.$computer->qr_code) }}" width="80">
    @else
        <span class="text-muted">Belum ada</span>
    @endif
</td>

                <td>
                    <!-- Tombol Edit -->
                    <button class="btn btn-warning btn-sm" 
                        data-bs-toggle="modal" 
                        data-bs-target="#editComputerModal{{ $computer->id }}">
                        Edit
                    </button>

                    <!-- Tombol Delete -->
                    <form action="{{ route('computers.destroy', $computer) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus komputer?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>

            <!-- Modal Edit Computer -->
            <div class="modal fade" id="editComputerModal{{ $computer->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <form action="{{ route('computers.update', $computer) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="modal-header">
                                <h5 class="modal-title">Edit Komputer</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label>Nomor PC</label>
                                    <input type="text" name="nomor_pc" class="form-control" value="{{ $computer->nomor_pc }}" required>
                                </div>
                                <div class="mb-3">
                                    <label>Status</label>
                                    <select name="status" class="form-select">
                                        <option value="ready" {{ $computer->status=='ready'?'selected':'' }}>Ready</option>
                                        <option value="booked" {{ $computer->status=='booked'?'selected':'' }}>Booked</option>
                                        <option value="using" {{ $computer->status=='using'?'selected':'' }}>Using</option>
                                        <option value="selesai" {{ $computer->status=='selesai'?'selected':'' }}>Selesai</option>
                                    </select>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button class="btn btn-primary" type="submit">Update</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!-- Modal Tambah Computer -->
<div class="modal fade" id="createComputerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('computers.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Komputer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Nomor PC</label>
                        <input type="text" name="nomor_pc" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Status</label>
                        <select name="status" class="form-select">
                            <option value="ready">Ready</option>
                            <option value="booked">Booked</option>
                            <option value="using">Using</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
