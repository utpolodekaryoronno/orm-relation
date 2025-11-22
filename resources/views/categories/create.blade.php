@extends('layouts.app')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                @include('layoutMessage.message')
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                    <h3 class="card-title text-center mb-4">Create Cagegory</h3>

                    <form action="{{ route('categories.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                        <label for="name" class="form-label">Cagegory Name</label>
                        <input type="text" class="form-control" name="name" id="name" placeholder="Enter your category name">
                        </div>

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
