@extends('layouts.app')
@section('title', 'Show User')
@section('content')
    <div class="container">
        <div class="row justify-content-center mt-4">
            <div class="col-md-6">
                <h2>User Profile</h2>
                <div class="card">
                    <div class="card-body">
                        <h4>{{ $user->name }}</h4>
                        <p><strong>Email:</strong> {{ $user->email }}</p>
                        <p><strong>Phone:</strong> {{ $user->profile?->phone ?? "N/A"}}</p>
                        <p><strong>Address:</strong> {{ $user->profile?->address ?? "N/A"}}</p>
                        <p><strong>Joined:</strong> {{ $user->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <a href="{{ route('users.index') }}" class="btn btn-secondary mt-3">Back to List</a>
            </div>
        </div>
    </div>
@endsection
