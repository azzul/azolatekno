@extends('admin.layouts.app')

@section('title', 'Edit Layanan: ' . $layanan->nama_produk)
@section('page-title', 'Edit Layanan: ' . $layanan->nama_produk)
@section('page-subtitle', 'Perbarui konten, harga, atau galeri bukti hasil pengerjaan')

@section('content')
<form action="{{ route('admin.layanan.update', $layanan->id_produk) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.layanan.form')
</form>
@endsection
