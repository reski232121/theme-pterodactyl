@extends('layouts.admin')
@include('partials/admin.settings.nav', ['activeTab' => 'discord'])

@section('title')
    Discord
@endsection

@section('content-header')
    <h1>Discord<small>Choose which events reach your Discord channel and change the embed text.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li>Settings</li>
        <li class="active">Discord</li>
    </ol>
@endsection

@section('content')
    @yield('settings::nav')
    <form action="" method="POST">
        <div class="row">
            <div class="col-xs-12 col-lg-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Webhook</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="control-label">Discord webhook URL</label>
                            <input type="url" class="form-control" name="webhook:discord_url" value="{{ old('webhook:discord_url', config('webhook.discord_url')) }}" placeholder="https://discord.com/api/webhooks/...">
                            <p class="text-muted small">When set, server activity events are posted to this channel as embeds. Leave empty to disable. Only Discord webhook addresses are accepted. Events containing passwords, tokens or secrets are never sent.</p>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-4">
                                <label class="control-label">Bot username</label>
                                <input type="text" class="form-control" name="webhook:discord_username" maxlength="80" value="{{ old('webhook:discord_username', config('webhook.discord_username')) }}">
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label">Embed author</label>
                                <input type="text" class="form-control" name="webhook:discord_author" maxlength="256" value="{{ old('webhook:discord_author', config('webhook.discord_author')) }}">
                            </div>
                            <div class="form-group col-md-4">
                                <label class="control-label">Embed color</label>
                                <input type="text" class="form-control" name="webhook:discord_color" maxlength="7" value="{{ old('webhook:discord_color', config('webhook.discord_color')) }}" placeholder="#06B6D4">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Admin actions</label>
                            <select class="form-control" name="webhook:notify_admin">
                                <option value="false" @if(!config('webhook.notify_admin')) selected @endif>Do not report</option>
                                <option value="true" @if(config('webhook.notify_admin')) selected @endif>Report successful admin changes</option>
                            </select>
                            <p class="text-muted small">Posts one embed for each successful create, update or delete in the admin area.</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-lg-6">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Embed Text</h3>
                    </div>
                    <div class="box-body">
                        <div class="form-group">
                            <label class="control-label">Activity embed title</label>
                            <input type="text" class="form-control" name="webhook:activity_title" maxlength="256" value="{{ old('webhook:activity_title', config('webhook.activity_title')) }}">
                            <p class="text-muted small">Used for every server activity event without its own text below.</p>
                        </div>
                        <div class="form-group">
                            <label class="control-label">Admin embed title</label>
                            <input type="text" class="form-control" name="webhook:admin_title" maxlength="256" value="{{ old('webhook:admin_title', config('webhook.admin_title')) }}">
                            <p class="text-muted small">Used for each admin action.</p>
                        </div>
                        <div class="alert alert-info no-margin">
                            <p><b>Placeholders</b></p>
                            <p class="small no-margin">
                                <code>:event</code> event name &middot;
                                <code>:server</code> server name &middot;
                                <code>:actor</code> user &middot;
                                <code>:description</code> default activity text &middot;
                                <code>:action</code> admin route name
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header with-border">
                        <h3 class="box-title">Text per Event</h3>
                    </div>
                    <div class="box-body">
                        <p class="text-muted">
                            Add a row to change the title or description for one event. For example, the event
                            <code>server:power.start</code> can show <code>Server started</code>. A row replaces the
                            templates above for that event only.
                        </p>
                        <table class="table table-condensed" id="discord-messages">
                            <thead>
                                <tr>
                                    <th style="width: 30%;">Event</th>
                                    <th style="width: 30%;">Title</th>
                                    <th>Description</th>
                                    <th style="width: 40px;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php($rows = old('messages', $messages->map(fn ($message) => ['event' => $message->event, 'title' => $message->title, 'description' => $message->description])->all()))
                                @foreach ($rows as $index => $row)
                                    <tr>
                                        <td><input type="text" class="form-control" name="messages[{{ $index }}][event]" maxlength="191" value="{{ $row['event'] ?? '' }}" placeholder="server:power.start"></td>
                                        <td><input type="text" class="form-control" name="messages[{{ $index }}][title]" maxlength="256" value="{{ $row['title'] ?? '' }}"></td>
                                        <td><input type="text" class="form-control" name="messages[{{ $index }}][description]" maxlength="4000" value="{{ $row['description'] ?? '' }}"></td>
                                        <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <button type="button" class="btn btn-sm btn-primary" id="add-message-row">Add Event Text</button>
                    </div>
                </div>
                <div class="box box-primary">
                    <div class="box-footer">
                        {{ csrf_field() }}
                        <button type="submit" class="btn btn-sm btn-primary pull-right">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('footer-scripts')
    @parent
    <script>
        $(function () {
            var next = {{ count(old('messages', $messages)) }};

            $('#add-message-row').on('click', function () {
                var row = $('<tr>');
                row.append($('<td>').append($('<input type="text" class="form-control" maxlength="191" placeholder="server:power.start">').attr('name', 'messages[' + next + '][event]')));
                row.append($('<td>').append($('<input type="text" class="form-control" maxlength="256">').attr('name', 'messages[' + next + '][title]')));
                row.append($('<td>').append($('<input type="text" class="form-control" maxlength="4000">').attr('name', 'messages[' + next + '][description]')));
                row.append($('<td>').append($('<button type="button" class="btn btn-sm btn-danger remove-row"><i class="fa fa-trash"></i></button>')));
                $('#discord-messages tbody').append(row);
                next++;
            });

            $('#discord-messages').on('click', '.remove-row', function () {
                $(this).closest('tr').remove();
            });
        });
    </script>
@endsection
