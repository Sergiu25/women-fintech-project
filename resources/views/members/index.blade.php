@extends('layouts.app')

@section('content')

    <h1 class="mb-3">Members</h1>
    <a href="{{ route('members.export') }}" class="btn btn-success mb-3">
        Export CSV
    </a>

    <form method="GET" action="{{ route('members.index') }}" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control"
                   placeholder="Name or email" value="{{ request('search') }}">
        </div>

        <div class="col-md-3">
            <input type="text" name="profession" class="form-control"
                   placeholder="Profession" value="{{ request('profession') }}">
        </div>

        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Status</option>
                <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>
                    Active
                </option>
                <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>
                    Inactive
                </option>
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-primary w-100">Filter</button>
        </div>
    </form>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Profession</th>
            <th>Company</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($members as $member)
            <tr>
                <td>{{ $member->name }}</td>
                <td>{{ $member->email }}</td>
                <td>{{ $member->profession }}</td>
                <td>{{ $member->company }}</td>
                <td>{{ $member->status }}</td>
                <td>
                    <a href="{{ route('members.show', $member->id) }}"
                       class="btn btn-sm btn-info">
                        View
                    </a>

                    <a href="{{ route('members.edit', $member->id) }}"
                       class="btn btn-sm btn-warning">
                        Edit
                    </a>

                    <form action="{{ route('members.destroy', $member->id) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>

    {{ $members->links() }}

@endsection
