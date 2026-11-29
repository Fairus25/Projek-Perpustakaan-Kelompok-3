@extends('layouts.app')
@section('title', 'Detail Peminjaman')

@section('content')
<h2>Detail Peminjaman #{{ $borrowing->id }}</h2>

@error('borrowing')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<dl class="row">
    <dt class="col-sm-3">Anggota</dt>
    <dd class="col-sm-9">{{ $borrowing->member->name }}</dd>

    <dt class="col-sm-3">Petugas</dt>
    <dd class="col-sm-9">{{ $borrowing->user->name }}</dd>

    <dt class="col-sm-3">Tanggal Pinjam</dt>
    <dd class="col-sm-9">{{ $borrowing->borrowed_at->format('d-m-Y') }}</dd>

    <dt class="col-sm-3">Jatuh Tempo</dt>
    <dd class="col-sm-9">{{ $borrowing->due_date->format('d-m-Y') }}</dd>

    <dt class="col-sm-3">Tanggal Kembali</dt>
    <dd class="col-sm-9">{{ $borrowing->returned_at?->format('d-m-Y') ?? '-' }}</dd>

    <dt class="col-sm-3">Status</dt>
    <dd class="col-sm-9">
        <span class="badge {{ $borrowing->status === 'borrowed' ? 'bg-warning text-dark' : 'bg-success' }}">
            {{ $borrowing->status }}
        </span>
    </dd>
</dl>

<h5>Buku yang Dipinjam</h5>
<ul>
    @foreach ($borrowing->books as $book)
        <li>{{ $book->title }} ({{ $book->category?->name ?? 'Tanpa kategori' }})</li>
    @endforeach
</ul>

@if ($borrowing->status === 'borrowed')
    <form action="{{ route('borrowings.return', $borrowing) }}" method="POST" class="d-inline"
          onsubmit="return confirm('Kembalikan semua buku pada transaksi ini?')">
        @csrf
        @method('PATCH')
        <button type="submit" class="btn btn-success">Kembalikan Buku</button>
    </form>
@endif

<a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Kembali</a>
@endsection