@extends('admin.layouts.app')

@section('title', 'Buat Halaman SEO Baru')
@section('page-title', 'Buat Halaman SEO (Custom Content)')
@section('page-subtitle', 'Buat halaman pilar atau landing page baru dengan keyword yang ditargetkan')

@section('content')
<form action="{{ route('admin.custom-content.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.custom-content.form')
</form>
@endsection
