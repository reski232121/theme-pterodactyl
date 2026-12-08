@extends('layouts.admin')
@include('partials/admin.settings.nav', ['activeTab' => 'subdomains'])

@section('title')
    Subdomain Settings
@endsection

@section('content-header')
    <h1>Subdomain Settings<small>Assign a subdomain to each server and optionally sync it to Cloudflare.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Settings</li>
    </ol>
@endsection

@section('content')
    @yield('settings::nav')
    <div class="row">
        <div class="col-xs-12">
            <form action="{{ route('admin.settings.subdomains') }}" method="POST">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Base domain</h3>
                    </div>
                    <div class="box-body">
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label">Base domain</label>
                                <input type="text" name="subdomain:domain" class="form-control" value="{{ old('subdomain:domain', config('subdomain.domain')) }}" placeholder="example.com">
                                <p class="text-muted small">Server subdomains are recorded as <code>&lt;subdomain&gt;.&lt;base domain&gt;</code>.</p>
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">CNAME target</label>
                                <input type="text" name="subdomain:target" class="form-control" value="{{ old('subdomain:target', config('subdomain.target')) }}" placeholder="node.example.com">
                                <p class="text-muted small">Leave empty to use the node FQDN of each server.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Cloudflare (optional)</h3>
                    </div>
                    <div class="box-body">
                        <p class="text-muted">When a token and zone are filled in, saving a server subdomain creates or updates a CNAME record. Without them the subdomain is only stored for manual DNS setup.</p>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="control-label">Cloudflare API token</label>
                                <input type="password" name="subdomain:cloudflare_token" class="form-control" value="" autocomplete="new-password" placeholder="{{ config('subdomain.cloudflare_token') ? '•••••••• (leave blank to keep)' : '' }}">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="control-label">Cloudflare zone ID</label>
                                <input type="text" name="subdomain:cloudflare_zone" class="form-control" value="{{ old('subdomain:cloudflare_zone', config('subdomain.cloudflare_zone')) }}">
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
