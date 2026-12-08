@extends('layouts.app')
@section('title', 'Tambah Kategori')
@section('content')
@php($wasteCategory = new \App\Models\WasteCategory())
@include('waste-categories._form')
@endsection
