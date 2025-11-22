@extends('layouts.app')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                @include('layoutMessage.message')
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">Create Tags</h3>

                    <form action="{{ route('tags.store') }}" method="POST">
                        @csrf
                         <input type="text" class="form-control" value="{{ old('name')}}" name="name" id="name" placeholder="Enter Tag name">
                        <br>

                        <!-- Submit -->
                        <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg rounded-3">Submit</button>
                        </div>
                    </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
