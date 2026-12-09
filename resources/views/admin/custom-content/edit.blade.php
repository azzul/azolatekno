@extends('admin.layouts.app')

@section('title', 'Edit Halaman SEO: ' . $content->judul)
@section('page-title', 'Edit Halaman: ' . $content->judul)
@section('page-subtitle', 'Perbarui konten, meta SEO, FAQ, dan galeri bukti pengerjaan')

@section('content')
<form action="{{ route('admin.custom-content.update', $content->id_content) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.custom-content.form')
</form>
@endsection
