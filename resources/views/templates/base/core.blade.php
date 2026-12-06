@extends('templates/wrapper', [
    'css' => ['body' => 'bg-neutral-800'],
])

@section('above-container')
    @include('partials.announcements.banner')
@endsection

@section('container')
    <div id="modal-portal"></div>
    <div id="app"></div>
@endsection
