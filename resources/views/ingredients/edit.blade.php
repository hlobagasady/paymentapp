@extends('layouts.app')
@section('title', 'Edit Bahan')
@section('page-title', 'Edit Bahan')
@section('page-subtitle', 'Perbarui stok dan informasi bahan baku')

@section('content')
    @include('ingredients.partials.form', ['ingredient' => $ingredient])
@endsection
