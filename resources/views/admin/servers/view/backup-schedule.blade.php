@extends('layouts.admin')

@section('title')
    Server — {{ $server->name }}: Backup Schedule
@endsection

@section('content-header')
    <h1>{{ $server->name }}<small>Automatic backup schedules.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.servers') }}">Servers</a></li>
        <li><a href="{{ route('admin.servers.view', $server->id) }}">{{ $server->name }}</a></li>
        <li class="active">Backup Schedule</li>
    </ol>
@endsection

@section('content')
@include('admin.servers.partials.navigation')
<div class="row">
    <div class="col-md-5">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">New Schedule</h3>
            </div>
            <form action="{{ route('admin.servers.view.backup-schedule.store', $server->id) }}" method="POST">
                <div class="box-body">
                    <div class="form-group">
                        <label class="control-label">Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', 'Automatic backups') }}">
                    </div>
                    <div class="form-group">
                        <label class="control-label">Frequency</label>
                        <select name="frequency" class="form-control" id="pFrequency">
                            <option value="hourly">Every hour</option>
                            <option value="daily" selected>Every day at 03:00</option>
                            <option value="weekly">Every Sunday at 03:00</option>
                            <option value="custom">Custom cron</option>
                        </select>
                    </div>
                    <div id="pCustomCron" style="display:none;">
                        <div class="form-group">
                            <label class="control-label">Minute</label>
                            <input type="text" name="cron_minute" class="form-control" value="0">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Hour</label>
                            <input type="text" name="cron_hour" class="form-control" value="*">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Day of month</label>
                            <input type="text" name="cron_day_of_month" class="form-control" value="*">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Month</label>
                            <input type="text" name="cron_month" class="form-control" value="*">
                        </div>
                        <div class="form-group">
                            <label class="control-label">Day of week</label>
                            <input type="text" name="cron_day_of_week" class="form-control" value="*">
                        </div>
                    </div>
                    <div class="checkbox checkbox-primary">
                        <input type="checkbox" name="is_active" id="pIsActive" value="1" checked>
                        <label for="pIsActive">Schedule enabled</label>
                    </div>
                    <div class="checkbox checkbox-primary">
                        <input type="checkbox" name="only_when_online" id="pOnlyOnline" value="1">
                        <label for="pOnlyOnline">Only when the server is online</label>
                    </div>
                    <p class="text-muted small">The server backup limit ({{ $server->backup_limit }}) still applies; older backups are rotated by the panel.</p>
                </div>
                <div class="box-footer">
                    {!! csrf_field() !!}
                    <button type="submit" class="btn btn-sm btn-primary pull-right">Create Schedule</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-7">
        <div class="box">
            <div class="box-header with-border">
                <h3 class="box-title">Existing Schedules</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Cron</th>
                            <th>Status</th>
                            <th>Last run</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schedules as $schedule)
                            <tr>
                                <td>{{ $schedule->name }}</td>
                                <td><code>{{ $schedule->cron_minute }} {{ $schedule->cron_hour }} {{ $schedule->cron_day_of_month }} {{ $schedule->cron_month }} {{ $schedule->cron_day_of_week }}</code></td>
                                <td>{{ $schedule->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>{{ $schedule->last_run_at ? $schedule->last_run_at->diffForHumans() : 'Never' }}</td>
                                <td class="text-right">
                                    <form action="{{ route('admin.servers.view.backup-schedule.delete', [$server->id, $schedule->id]) }}" method="POST">
                                        {!! csrf_field() !!}
                                        {!! method_field('DELETE') !!}
                                        <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No schedules have been created for this server.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $('#pFrequency').on('change', function () {
            $('#pCustomCron').toggle($(this).val() === 'custom');
        });
    </script>
@endsection
