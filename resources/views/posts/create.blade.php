@extends('layouts.app')
@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                @include('layoutMessage.message')

                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <h3 class="card-title text-center mb-4">Create New Post</h3>
                        <form action="{{ route('posts.store') }}" method="POST">
                            @csrf

                            {{-- User --}}
                            <div class="mb-3">
                                <label for="user_id" class="form-label">Select User</label>
                                <select name="user_id" id="user_id" class="form-control">
                                    <option value="">-- Choose User --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Category --}}
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Select Category</label>
                                <select name="category_id" id="category_id" class="form-control">
                                    <option value="">-- Choose Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Title --}}
                            <div class="mb-3">
                                <label for="title" class="form-label">Post Title</label>
                                <input type="text" name="title" id="title"
                                    class="form-control" value="{{ old('title') }}" >
                            </div>

                            {{-- Tag --}}
                            <div class="mb-3">
                               <label for="tags">Tags:</label>
                                <input id="tags" name="tags" class="form-control">
                            </div>

                            {{-- Body --}}
                            <div class="mb-3">
                                <label for="body" class="form-label">Post Body</label>
                                <textarea name="body" id="body" rows="5"
                                    class="form-control" required>{{ old('body') }}
                                </textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Create Post</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
