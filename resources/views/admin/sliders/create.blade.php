@extends('admin.layout')

@section('title', 'Create Hero Slide')

@section('content')
    @include('admin.sliders._form', [
        'action' => route('admin.sliders.store'),
        'method' => 'POST',
        'slider' => $slider,
    ])
@endsection
