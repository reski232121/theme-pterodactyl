@extends('layouts.admin')

@section('title')
    Announcements
@endsection

@section('content-header')
    <h1>Announcements<small>Messages shown at the top of the panel.</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li class="active">Announcements</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-7">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Announcement List</h3>
            </div>
            <div class="box-body table-responsive no-padding">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Level</th>
                            <th class="text-center">Active</th>
                            <th>Window</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($announcements as $announcement)
                            <tr>
                                <td><a href="{{ route('admin.announcements.view', $announcement->id) }}">{{ $announcement->title }}</a></td>
                                <td><span class="label label-{{ $announcement->level === 'danger' ? 'danger' : $announcement->level }}">{{ $announcement->level }}</span></td>
                                <td class="text-center">
                                    @if($announcement->is_active)
                                        <i class="fa fa-check text-green"></i>
                                    @else
                                        <i class="fa fa-times text-muted"></i>
                                    @endif
                                </td>
                                <td>
                                    <small>
                                        {{ $announcement->starts_at?->format('Y-m-d H:i') ?? 'now' }}
                                        &rarr;
                                        {{ $announcement->ends_at?->format('Y-m-d H:i') ?? 'never' }}
                                    </small>
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('admin.announcements.view', $announcement->id) }}" class="btn btn-xs btn-primary">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">No announcements have been written yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($announcements->hasPages())
                <div class="box-footer">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </div>
    <div class="col-md-5">
        <div class="box box-success">
            <div class="box-header with-border">
                <h3 class="box-title">New Announcement</h3>
            </div>
            <form action="{{ route('admin.announcements') }}" method="POST">
                <div class="box-body">
                    <div class="form-group">
                        <label class="control-label">Title</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title') }}" maxlength="120" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Message</label>
                        <textarea class="form-control" name="body" rows="4" maxlength="2000" required>{{ old('body') }}</textarea>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label class="control-label">Level</label>
                            <select class="form-control" name="level">
                                @foreach(\Pterodactyl\Models\Announcement::LEVELS as $level)
                                    <option value="{{ $level }}" @selected(old('level', 'info') === $level)>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-sm-6">
                            <label class="control-label">Active</label>
                            <div class="checkbox" style="margin-top: 0;">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                                    Show this announcement
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label class="control-label">Starts at</label>
                            <input type="datetime-local" class="form-control" name="starts_at" value="{{ old('starts_at') }}">
                            <p class="text-muted"><small>Leave empty to show immediately.</small></p>
                        </div>
                        <div class="form-group col-sm-6">
                            <label class="control-label">Ends at</label>
                            <input type="datetime-local" class="form-control" name="ends_at" value="{{ old('ends_at') }}">
                            <p class="text-muted"><small>Leave empty to keep it visible.</small></p>
                        </div>
                    </div>
                </div>
                <div class="box-footer">
                    {{ csrf_field() }}
                    <button type="submit" class="btn btn-success pull-right">Create Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
