@extends('layouts.admin')

@section('title')
    Edit Announcement
@endsection

@section('content-header')
    <h1>Edit Announcement<small>{{ $announcement->title }}</small></h1>
    <ol class="breadcrumb">
        <li><a href="{{ route('admin.index') }}">Admin</a></li>
        <li><a href="{{ route('admin.announcements') }}">Announcements</a></li>
        <li class="active">Edit</li>
    </ol>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title">Announcement Details</h3>
            </div>
            <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST">
                <div class="box-body">
                    <div class="form-group">
                        <label class="control-label">Title</label>
                        <input type="text" class="form-control" name="title" value="{{ old('title', $announcement->title) }}" maxlength="120" required>
                    </div>
                    <div class="form-group">
                        <label class="control-label">Message</label>
                        <textarea class="form-control" name="body" rows="5" maxlength="2000" required>{{ old('body', $announcement->body) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label class="control-label">Level</label>
                            <select class="form-control" name="level">
                                @foreach(\Pterodactyl\Models\Announcement::LEVELS as $level)
                                    <option value="{{ $level }}" @selected(old('level', $announcement->level) === $level)>{{ ucfirst($level) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-sm-6">
                            <label class="control-label">Active</label>
                            <div class="checkbox" style="margin-top: 0;">
                                <label>
                                    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $announcement->is_active))>
                                    Show this announcement
                                </label>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-sm-6">
                            <label class="control-label">Starts at</label>
                            <input type="datetime-local" class="form-control" name="starts_at" value="{{ old('starts_at', $announcement->starts_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                        <div class="form-group col-sm-6">
                            <label class="control-label">Ends at</label>
                            <input type="datetime-local" class="form-control" name="ends_at" value="{{ old('ends_at', $announcement->ends_at?->format('Y-m-d\TH:i')) }}">
                        </div>
                    </div>
                    <p class="text-muted"><small>Created {{ $announcement->created_at->toDayDateTimeString() }}, last updated {{ $announcement->updated_at->diffForHumans() }}.</small></p>
                </div>
                <div class="box-footer">
                    {{ csrf_field() }}
                    {{ method_field('PATCH') }}
                    <button type="submit" class="btn btn-primary pull-right">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
    <div class="col-md-4">
        <div class="box box-danger">
            <div class="box-header with-border">
                <h3 class="box-title">Delete Announcement</h3>
            </div>
            <form action="{{ route('admin.announcements.delete', $announcement->id) }}" method="POST">
                <div class="box-body">
                    <p>Deleting an announcement removes it from the panel for every user. This cannot be undone.</p>
                </div>
                <div class="box-footer">
                    {{ csrf_field() }}
                    {{ method_field('DELETE') }}
                    <button type="submit" class="btn btn-danger pull-right">Delete Announcement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
