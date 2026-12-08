@extends('layouts.admin')
@include('partials/admin.settings.nav', ['activeTab' => 'theme'])

@section('title')
    Theme Settings
@endsection

@section('content-header')
    <h1>Theme Settings<small>Override branding and accent colours without editing theme.json.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Settings</li>
    </ol>
@endsection

@section('content')
    @yield('settings::nav')
    <div class="row">
        <div class="col-xs-12">
            <form action="{{ route('admin.settings.theme') }}" method="POST">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Branding</h3>
                    </div>
                    <div class="box-body">
                        <p class="text-muted">Leave a field empty to keep the value declared in <code>theme.json</code>. Paths are relative to the panel root, for example <code>/assets/svgs/zerosix-logo.svg</code>.</p>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label">Brand name</label>
                                <input type="text" name="theme:brand:name" class="form-control" value="{{ old('theme:brand:name', config('theme.brand.name')) }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">Logo path</label>
                                <input type="text" name="theme:brand:logo" class="form-control" value="{{ old('theme:brand:logo', config('theme.brand.logo')) }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">Favicon path</label>
                                <input type="text" name="theme:brand:favicon" class="form-control" value="{{ old('theme:brand:favicon', config('theme.brand.favicon')) }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">Login background path</label>
                                <input type="text" name="theme:brand:login_background" class="form-control" value="{{ old('theme:brand:login_background', config('theme.brand.login_background')) }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Accent colours</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label">Accent colour (500)</label>
                                <input type="text" name="theme:colors:primary:500" class="form-control" value="{{ old('theme:colors:primary:500', config('theme.colors.primary.500')) }}" placeholder="#06b6d4">
                                <p class="text-muted small">Hex colour used for accents, active navigation and focus rings.</p>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">Accent colour (600)</label>
                                <input type="text" name="theme:colors:primary:600" class="form-control" value="{{ old('theme:colors:primary:600', config('theme.colors.primary.600')) }}" placeholder="#0891b2">
                                <p class="text-muted small">A darker shade used for hover states and the admin sidebar.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-footer">
                        {!! csrf_field() !!}
                        <button type="submit" name="_method" value="PATCH" class="btn btn-sm btn-primary pull-right">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
