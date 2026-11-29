@extends('layouts.app')
@section('title', 'Pinjam Buku')

@section('content')
<h2>Form Peminjaman Buku</h2>

<form action="{{ route('borrowings.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="member_id" class="form-label">Anggota</label>
        <select name="member_id" id="member_id"
                class="form-select @error('member_id') is-invalid @enderror">
            <option value="">Pilih anggota</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}" @selected(old('member_id') == $member->id)>
                    {{ $member->name }}
                </option>
            @endforeach
        </select>
        @error('member_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Buku (hanya yang stoknya tersedia)</label>
        @foreach ($books as $book)
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="book_ids[]"
                       value="{{ $book->id }}" id="book{{ $book->id }}"
                       @checked(in_array($book->id, old('book_ids', [])))>
                <label class="form-check-label" for="book{{ $book->id }}">
                    {{ $book->title }} <small class="text-muted">(stok: {{ $book->stock }})</small>
                </label>
            </div>
        @endforeach
        @error('book_ids') <div class="text-danger small">{{ $message }}</div> @enderror
        @error('book_ids.*') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <p class="text-muted">Jatuh tempo otomatis 7 hari dari hari ini.</p>

    <button type="submit" class="btn btn-primary">Simpan Transaksi</button>
    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection