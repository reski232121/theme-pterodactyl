{{-- Automatic database backup form. Rendered on the Auto Backup page. --}}
<div class="row">
    <div class="col-xs-12 col-lg-8">
        <form action="{{ route('admin.backup.database.update') }}" method="POST">
            <div class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">Automatic Database Backup Settings</h3>
                </div>
                <div class="box-body">
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Status</label>
                            <select name="database_enabled" class="form-control">
                                <option value="false" @if(!$databaseEnabled) selected @endif>Disabled</option>
                                <option value="true" @if($databaseEnabled) selected @endif>Enabled</option>
                            </select>
                            <p class="text-muted small">When enabled the panel writes one SQL dump for every server database each day.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Run At Every Day</label>
                            <input type="time" name="database_run_at" class="form-control" value="{{ old('database_run_at', $databaseRunAt) }}">
                            <p class="text-muted small">Server time. The panel cron must run every minute.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Backup Name</label>
                            <input type="text" name="database_name" class="form-control" maxlength="60" value="{{ old('database_name', $databaseName) }}">
                            <p class="text-muted small"><code>[DATE]</code> becomes the current date.</p>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="form-group col-md-4">
                            <label class="control-label">Days to Store</label>
                            <input type="number" name="database_days" min="0" max="3650" class="form-control" value="{{ old('database_days', $databaseDays) }}">
                            <p class="text-muted small">Every dump from the last days is kept.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Weeks to Store</label>
                            <input type="number" name="database_weeks" min="0" max="520" class="form-control" value="{{ old('database_weeks', $databaseWeeks) }}">
                            <p class="text-muted small">Keep the first dump of each week.</p>
                        </div>
                        <div class="form-group col-md-4">
                            <label class="control-label">Months to Store</label>
                            <input type="number" name="database_months" min="0" max="120" class="form-control" value="{{ old('database_months', $databaseMonths) }}">
                            <p class="text-muted small">Keep the first dump of each month.</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="excluded_hosts" class="control-label">Excluded Database Hosts</label>
                        <select id="excluded_hosts" name="database_excluded_hosts[]" class="form-control" multiple>
                            @foreach ($databaseHosts as $host)
                                <option value="{{ $host->id }}" @if(in_array($host->id, old('database_excluded_hosts', $excludedHosts))) selected @endif>{{ $host->name }}</option>
                            @endforeach
                        </select>
                        <p class="text-muted small">Databases on these hosts are skipped.</p>
                    </div>
                    <div class="alert alert-info no-margin">
                        The dump needs the <code>mysqldump</code> program on the panel host. The panel runs it with the database credentials from the database host, writes a temporary option file that only the panel user can read, and removes it after the dump.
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
                <h3 class="box-title">Database Backup Help</h3>
            </div>
            <div class="box-body">
                <p>The retention rule is the same as the file backup: every dump from the day window is kept, plus the first dump of each kept week and month.</p>
                <p>All three counters at <b>0</b> keeps every automatic dump. The newest dump of a database is always kept.</p>
                <p>Users see the dumps on the Databases page. They can download a dump but cannot change or remove it. A dump contains the full database content, so a download needs the <code>database.view_password</code> permission.</p>
                <p>Set <code>ZEROSIX_MYSQLDUMP</code> in the panel environment when the program is not on the default path.</p>
            </div>
        </div>
    </div>
</div>
