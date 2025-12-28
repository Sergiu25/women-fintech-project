@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Events</h1>

    <a href="{{ route('events.create') }}" class="btn btn-success mb-3">
        Add Event
    </a>

    @if($events->isEmpty())
        <p>No events available.</p>
    @else
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>Name</th>
                <th>Date</th>
                <th>Description</th>
            </tr>
            </thead>
            <tbody>
            @foreach($events as $event)
                <tr>
                    <td>{{ $event->name }}</td>
                    <td>{{ \Carbon\Carbon::parse($event->event_date)->format('d.m.Y H:i') }}</td>
                    <td>{{ $event->description }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>

        {{ $events->links() }}
    @endif
@endsection
