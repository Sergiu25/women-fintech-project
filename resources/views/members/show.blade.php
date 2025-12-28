@extends('layouts.app')

@section('content')
    <h2>{{ $member->name }}</h2>
    <p><strong>Email:</strong> {{ $member->email }}</p>
    <p><strong>Profession:</strong> {{ $member->profession }}</p>

    <hr>

    <h4>Success stories</h4>

    <a href="{{ route('success-stories.create', $member->id) }}"
       class="btn btn-success mb-3">
        Add success story
    </a>

    @if($member->successStories->isEmpty())
        <p>No stories yet.</p>
    @else
        @foreach($member->successStories as $story)
            <div class="card mb-2">
                <div class="card-body">
                    <h5>{{ $story->title }}</h5>
                    <p>{{ $story->story }}</p>

                    <form method="POST"
                          action="{{ route('success-stories.destroy', $story->id) }}">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    @endif
@endsection
