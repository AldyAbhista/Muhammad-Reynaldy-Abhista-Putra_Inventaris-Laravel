@extends('layouts.master')
@section('content')

<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Halaman Laporan</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <p>Ini adalah halaman laporan</p>
            
            <a href="/admin/laporan/barang" target="_blank" class="btn btn-primary">
                <i class="fas fa-print"></i> CETAK LAPORAN BARANG
            </a>
        </div>
    </div>
</div>

@endsection