@extends('templates/wrapper', [
    'css' => ['body' => 'bg-neutral-900']
])

@section('above-container')
    @include('partials.announcements.banner')
@endsection

@section('container')
    <div id="app"></div>
@endsection
