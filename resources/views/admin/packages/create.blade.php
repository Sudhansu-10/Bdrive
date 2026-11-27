@extends('layouts.app')

@section('title', 'Add Package')

@section('content')
    @include('admin.packages._form', ['package' => null])
@endsection