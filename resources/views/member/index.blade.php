
@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1" style="color:#842B55;">
                Manajemen Anggota
            </h3>
            <p class="text-muted mb-0">
                Kelola data anggota perpustakaan SmartLibrary
            </p>
        </div>

        <a href="{{ route('staff.members.create') }}"
           class="btn text-white"
           style="background:#C65A85;">
            + Tambah Anggota
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body">

            <form action="{{ route('staff.members.index') }}"
                  method="GET"
                  class="mb-4">
                <div class="input-group">
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari nomor anggota, nama, atau email..."
                           value="{{ $search }}">

                    <button class="btn text-white"
                            style="background:#C65A85;"
                            type="submit">
                        Cari
                    </button>

                    <a href="{{ route('staff.members.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead style="background:#FCE4EC;">
                        <tr>
                            <th>No</th>
                            <th>Kode Anggota</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Tanggal Bergabung</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($members as $member)
                            <tr>
                                <td>
                                    {{ $members->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $member->member_code }}
                                </td>

                                <td>{{ $member->name }}</td>

                                <td>{{ $member->email }}</td>

                                <td>{{ $member->phone ?? '-' }}</td>

                                <td>
                                    {{ $member->join_date->format('d-m-Y') }}
                                </td>

                                <td>
                                    @if($member->status === 'active')
                                        <span class="badge bg-success">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Tidak Aktif
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('staff.members.edit', $member->id) }}"
                                           class="btn btn-sm btn-warning">
                                            Edit
                                        </a>

                                        <form action="{{ route('staff.members.destroy', $member->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8"
                                    class="text-center text-muted py-4">
                                    Belum ada data anggota.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $members->links() }}
            </div>

        </div>
    </div>
</div>
@endsection
