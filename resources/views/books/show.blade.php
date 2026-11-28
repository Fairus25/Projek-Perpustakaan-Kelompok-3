@extends('layouts.app')

@section('title', 'Detail Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h1 class="h5 mb-0">Detail Buku</h1>
                <a href="{{ route('books.index') }}" class="btn btn-sm btn-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-3">Judul</dt>
                    <dd class="col-sm-9">{{ $book->title }}</dd>

                    <dt class="col-sm-3">Penulis</dt>
                    <dd class="col-sm-9">{{ $book->author }}</dd>

                    <dt class="col-sm-3">Tahun Terbit</dt>
                    <dd class="col-sm-9">{{ $book->year }}</dd>

                    <dt class="col-sm-3">Kategori</dt>
                    <dd class="col-sm-9">{{ $book->category->name ?? '-' }}</dd>

                    <dt class="col-sm-3">Stok</dt>
                    <dd class="col-sm-9">{{ $book->stock }}</dd>
                </dl>
            </div>
            <div class="card-footer bg-white d-flex justify-content-end gap-2">
                <a href="{{ route('books.edit', $book) }}" class="btn btn-warning">Edit</a>
            </div>
        </div>
    </div>
</div>
@endsection