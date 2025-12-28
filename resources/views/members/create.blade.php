@extends('layouts.app')

@section('content')
    <h1 class="mb-3">Add Member</h1>

    <form action="{{ route('members.store') }}" method="POST">
        @csrf
        @include('members._form')
        <button class="btn btn-success">Save</button>
    </form>
@endsection
