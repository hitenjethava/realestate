@extends('layouts.admin')

@section('title', 'Create Property | Luxe Estates Admin')
@section('page_title', 'Add Property')
@section('page_subtitle', 'Create a new listing and upload its gallery.')

@section('content')
    <form method="POST" action="{{ route('admin.properties.store') }}" enctype="multipart/form-data">
        @include('admin.properties._form', ['submitLabel' => 'Create Property'])
    </form>
@endsection
