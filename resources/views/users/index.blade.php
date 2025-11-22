@extends('layouts.app')
@section('title', 'All Users')


@section('content')
<div class="container">
    <div class="row justify-content-center mt-4">
        <div class="col-md-6">
            @include('layoutMessage.message')
        </div>
    </div>

    <div class="text-center">
        <h1>Users</h1>
        <div class="d-flex justify-content-between">
            <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">+ Add User</a>
            <a href="{{ route('profiles.create') }}" class="btn btn-primary mb-3">+ Add Profile</a>
        </div>
    </div>

    <table id="usersTable" class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th class="text-center">Email</th>
                <th class="text-center">Phone</th>
                <th class="text-center">Address</th>
                <th class="text-end">Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $user->name }}</td>
                <td class="text-center">{{ $user->email }}</td>
                <td class="text-center">{{ $user->profile?->phone ?? 'N/A' }}</td>
                <td class="text-center">{{ $user->profile?->address ?? 'N/A' }}</td>
                <td class="text-end">
                    <a href="{{ route('users.show',$user->id) }}" class="btn btn-info btn-sm">Show</a>
                    <a href="{{ route('users.edit',$user->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('users.destroy',$user->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

