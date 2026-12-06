@extends('layouts.admin')

@section('title')
    Activity Log
@endsection

@section('content-header')
    <h1>Activity Log<small>Every recorded action on the panel, newest first.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Activity</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Recent Activity</h3>
                <div class="box-tools">
                    <form action="{{ route('admin.activity') }}" method="GET" class="form-inline">
                        <input type="text" name="event" class="form-control input-sm" value="{{ $filters['event'] ?? '' }}" placeholder="Event, e.g. server:power">
                        <input type="text" name="actor" class="form-control input-sm" value="{{ $filters['actor'] ?? '' }}" placeholder="User email">
                        <button type="submit" class="btn btn-sm btn-default"><i class="fa fa-search"></i></button>
                        @if(!empty($filters['event']) || !empty($filters['actor']))
                            <a href="{{ route('admin.activity') }}" class="btn btn-sm btn-link">Clear</a>
                        @endif
                    </form>
                </div>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>When</th>
                            <th>User</th>
                            <th>Event</th>
                            <th>Description</th>
                            <th>IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td>
                                    <span data-toggle="tooltip" title="{{ $log->timestamp->toDayDateTimeString() }}">
                                        {{ $log->timestamp->diffForHumans() }}
                                    </span>
                                </td>
                                <td>
                                    @if($log->actor)
                                        {{ $log->actor->email }}
                                    @elseif($log->apiKey)
                                        API key #{{ $log->api_key_id }}
                                    @else
                                        <span class="text-muted">System</span>
                                    @endif
                                </td>
                                <td><code>{{ $log->event }}</code></td>
                                <td>
                                    @if(\Illuminate\Support\Facades\Lang::has('activity.' . $log->event))
                                        {{ __('activity.' . $log->event, $log->properties?->toArray() ?? []) }}
                                    @else
                                        <span class="text-muted">{{ $log->event }}</span>
                                    @endif
                                </td>
                                <td><code>{{ $log->ip }}</code></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No activity matches the current filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="box-footer">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
