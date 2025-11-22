@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                @include('layoutMessage.message')

                <h4 class="mt-3 mb-3 text-center">Comment on Post</h4>
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body p-4">
                        <form action="{{ route('comments.store') }}" method="POST">
                            @csrf

                            {{-- Select User --}}
                            <div class="mb-3">
                                <label for="user_id">Select User</label>
                                <select name="user_id" id="user_id" class="form-control">
                                    <option value="">-- Choose User --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Select Post (Grouped by User) --}}
                            <div class="mb-3">
                                <label for="post_id">Select Post</label>
                                <select name="post_id" id="post_id" class="form-control">
                                    <option value="">-- Choose Post --</option>
                                    @foreach($users as $user)
                                        <optgroup label="{{ $user->name }}">
                                            @foreach($user->posts as $post)
                                                <option value="{{ $post->id }}">{{ $post->title }}</option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Comment Content --}}
                            <div class="mb-3">
                                <label for="content">Comment</label>
                                <textarea name="content" id="content" rows="3" class="form-control"></textarea>
                            </div>

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Save Comment</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('comments.index') }}" class="btn btn-primary">See All Comments</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
