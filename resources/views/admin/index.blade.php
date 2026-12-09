@extends('layouts.admin')

@section('title')
    Administration
@endsection

@section('content-header')
    <h1>Administrative Overview<small>A quick glance at your system.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Index</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box
            @if($version->isLatestPanel())
                box-success
            @else
                box-danger
            @endif
        ">
            <div class="box-header with-border">
                <h3 class="box-title">System Information</h3>
            </div>
            <div class="box-body">
                @if ($version->isLatestPanel())
                    You are running {{ config('theme.name') ?: config('app.name') }} <code>{{ config('theme.version') }}</code> based on Pterodactyl Panel version <code>{{ config('app.version') }}</code>. Your panel is up-to-date!
                @else
                    Your panel is <strong>not up-to-date!</strong> The latest version is <a href="https://github.com/Pterodactyl/Panel/releases/v{{ $version->getPanel() }}" target="_blank"><code>{{ $version->getPanel() }}</code></a> and you are currently running version <code>{{ config('app.version') }}</code>. You can find instructions on how to update your panel <a href="https://github.com/reski232121/theme-pterodactyl#updating-an-existing-panel">here</a>.
                @endif
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="https://github.com/reski232121/theme-pterodactyl/issues" target="_blank" rel="noopener"><button class="btn btn-default" style="width:100%;"><i class="fa fa-fw fa-support"></i> Get Help</button></a>
    </div>
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="https://github.com/reski232121/theme-pterodactyl#readme" target="_blank" rel="noopener"><button class="btn btn-primary" style="width:100%;"><i class="fa fa-fw fa-link"></i> Documentation</button></a>
    </div>
    <div class="clearfix visible-xs-block">&nbsp;</div>
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="https://github.com/reski232121/theme-pterodactyl" target="_blank" rel="noopener"><button class="btn btn-default" style="width:100%;"><i class="fa fa-fw fa-github"></i> GitHub</button></a>
    </div>
    <div class="col-xs-6 col-sm-3 text-center">
        <a href="{{ config('theme.brand.url', '/') }}"><button class="btn btn-default" style="width:100%;"><i class="fa fa-fw fa-home"></i> Panel Home</button></a>
    </div>
</div>
@endsection
