@extends('layouts.admin')

@section('title')
    Auto Backup
@endsection

@section('content-header')
    <h1>Auto Backup<small>Create one file backup and one database dump per day for every server.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Auto Backup</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-xs-12 col-lg-8">
        <form action="{{ route('admin.backup.update') }}" method="POST">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Automatic Backup Settings</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Status</label>
                            <select name="enabled" class="form-control">
                                <option value="false" @if(!$enabled) selected @endif>Disabled</option>
                                <option value="true" @if($enabled) selected @endif>Enabled</option>
                            </select>
                            <p class="text-muted small">When enabled the panel starts one backup each day for every server with a backup limit above 0.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Run At Every Day</label>
                            <input type="time" name="run_at" class="form-control" value="{{ old('run_at', $runAt) }}">
                            <p class="text-muted small">Server time. The panel cron must run every minute.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Backup Name</label>
                            <input type="text" name="backup_name" class="form-control" maxlength="40" value="{{ old('backup_name', $name) }}">
                            <p class="text-muted small"><code>[DATE]</code> becomes the current date.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Days to Store</label>
                            <input type="number" name="days" min="0" max="3650" class="form-control" value="{{ old('days', $days) }}">
                            <p class="text-muted small">Every backup from the last days is kept.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Weeks to Store</label>
                            <input type="number" name="weeks" min="0" max="520" class="form-control" value="{{ old('weeks', $weeks) }}">
                            <p class="text-muted small">Keep the first backup of each week.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Months to Store</label>
                            <input type="number" name="months" min="0" max="120" class="form-control" value="{{ old('months', $months) }}">
                            <p class="text-muted small">Keep the first backup of each month.</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="excluded_nodes" class="control-label">Excluded Nodes</label>
                        <select id="excluded_nodes" name="excluded_nodes[]" class="form-control" multiple>
                            @foreach ($nodes as $node)
                                <option value="{{ $node->id }}" @if(in_array($node->id, old('excluded_nodes', $excludedNodes))) selected @endif>{{ $node->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-muted small">Servers on these nodes are skipped.</p>
                    </div>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-sm btn-primary pull-right">Save</button>
                </div>
            </div>
        </form>
    </div>
    <div class="col-xs-12 col-lg-4">
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">Help</h3>
            </div>
            <div class="box-body">
                <p>Days, weeks and months work together. The panel keeps every backup from the day window, the first backup of each kept week, and the first backup of each kept month. Older backups are removed.</p>
                <p>All three counters at <b>0</b> keeps every automatic backup. The newest backup of a server is always kept.</p>
                <p>When a server is full, the oldest automatic backup is removed first. A backup that a user made is never removed to make space.</p>
                <p>Users see automatic backups in a separate list and cannot rename, lock or delete them. They can still download and restore them.</p>
            </div>
        </div>
    </div>
</div>

@include('admin.backup.database')
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('#excluded_nodes').select2({
            placeholder: '- Select Excluded Node(s) -',
        });
        $('#excluded_hosts').select2({
            placeholder: '- Select Excluded Database Host(s) -',
        });
    </script>
@endsection
