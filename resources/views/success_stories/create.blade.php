@extends('layouts.app')

@section('content')
    <h3>Add success story for {{ $member->name }}</h3>

    <form method="POST" action="{{ route('success-stories.store', $member->id) }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control">
        </div>

        <div class="mb-3">
            <label class="form-label">Story</label>
            <textarea name="story" class="form-control" rows="4"></textarea>
        </div>

        <button class="btn btn-primary">Save</button>
    </form>
@endsection
