@extends('layouts.app')

@section('title', 'Detail Anggota')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0">Detail Anggota</h1>
                <a href="{{ route('members.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Nama</dt>
                    <dd class="col-sm-9">{{ $member->name }}</dd>

                    <dt class="col-sm-3">Email</dt>
                    <dd class="col-sm-9">{{ $member->email ?? '-' }}</dd>

                    <dt class="col-sm-3">No. Telepon</dt>
                    <dd class="col-sm-9">{{ $member->phone }}</dd>

                    <dt class="col-sm-3">Alamat</dt>
                    <dd class="col-sm-9">{{ $member->address ?? '-' }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('members.edit', $member) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h2 class="h6 mb-0">Riwayat Peminjaman</h2>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($member->borrowings as $i => $borrowing)
                                <tr>
                                    <td>{{ $i + 1 }}</td>
                                    <td>{{ $borrowing->borrow_date ?? $borrowing->created_at?->format('d-m-Y') ?? '-' }}</td>
                                    <td>{{ $borrowing->return_date ?? '-' }}</td>
                                    <td>{{ $borrowing->status ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-3 text-muted">Belum ada riwayat peminjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection