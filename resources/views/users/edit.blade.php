@extends('layouts.app')
@section('title', 'Update a User')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">User Update</h3>

                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <!-- Name -->
                        <div class="mb-3">
                        <label for="name" class="form-label">Full Name</label>
                        <input type="text" class="form-control" value="{{ old('name', $user->name)}}"  name="name" id="name" placeholder="Enter your name">
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" aria-label="Disabled input example" disabled class="form-control" value="{{ old('email', $user->email)}}"  id="email" placeholder="Enter your email">
                        </div>

                        <!-- Submit -->
                        <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3">Update</button>
                        </div>
                    </form>

                    </div>
                </div>

                <div class="text-center">
                    <a href="{{ route('users.index') }}" class="btn btn-primary mt-4"> -> All Users</a>
                </div>
            </div>
        </div>
    </div>
@endsection
