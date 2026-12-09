@extends('admin.layouts.app')

@section('title', 'Tambah Layanan Baru')
@section('page-title', 'Tambah Layanan / Produk Baru')
@section('page-subtitle', 'Buat halaman layanan baru lengkap dengan harga dan galeri bukti kerja')

@section('content')
<form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.layanan.form')
</form>
@endsection
