@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Edit Member</h1>

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('members._form')
        <button class="btn btn-primary">Update</button>
    </form>
@endsection
