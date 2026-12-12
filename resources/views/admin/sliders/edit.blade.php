@extends('admin.layout')

@section('title', 'Edit Hero Slide')

@section('content')
    @include('admin.sliders._form', [
        'action' => route('admin.sliders.update', $slider),
        'method' => 'PUT',
        'slider' => $slider,
    ])
@endsection
