@extends('layouts.app')
@section('title', 'Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Transaksi Peminjaman</h2>
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">+ Pinjam Buku</a>
</div>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>#</th>
            <th>Anggota</th>
            <th>Petugas</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Jatuh Tempo</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $b)
        <tr>
            <td>{{ $b->id }}</td>
            <td>{{ $b->member->name }}</td>
            <td>{{ $b->user->name }}</td>
            <td>{{ $b->books->pluck('title')->join(', ') }}</td>
            <td>{{ $b->borrowed_at->format('d-m-Y') }}</td>
            <td>{{ $b->due_date->format('d-m-Y') }}</td>
            <td>
                <span class="badge {{ $b->status === 'borrowed' ? 'bg-warning text-dark' : 'bg-success' }}">
                    {{ $b->status }}
                </span>
            </td>
            <td>
                <a href="{{ route('borrowings.show', $b) }}" class="btn btn-sm btn-info">Detail</a>
                @if ($b->status === 'borrowed')
                    <form action="{{ route('borrowings.return', $b) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Kembalikan semua buku pada transaksi ini?')">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success">Kembalikan</button>
                    </form>
                @endif
            </td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center">Belum ada transaksi.</td></tr>
        @endforelse
    </tbody>
</table>
@endsection