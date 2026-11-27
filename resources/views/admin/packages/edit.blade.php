@extends('layouts.app')

@section('title', 'Edit Package')

@section('content')
    @include('admin.packages._form', ['package' => $package])
@endsection