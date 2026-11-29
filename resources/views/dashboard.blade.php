@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4">Dashboard</h2>

<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-bg-primary h-100">
            <div class="card-body">
                <h6 class="card-title">Jumlah Judul Buku</h6>
                <p class="display-6 mb-0">{{ $totalTitles }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-success h-100">
            <div class="card-body">
                <h6 class="card-title">Total Stok Buku</h6>
                <p class="display-6 mb-0">{{ $totalStock }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-info h-100">
            <div class="card-body">
                <h6 class="card-title">Jumlah Anggota</h6>
                <p class="display-6 mb-0">{{ $totalMembers }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-bg-warning h-100">
            <div class="card-body">
                <h6 class="card-title">Sedang Dipinjam</h6>
                <p class="display-6 mb-0">{{ $activeBorrowed }}</p>
            </div>
        </div>
    </div>
</div>
@endsection