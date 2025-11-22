@extends('layouts.app')


@section('content')
<div class="container py-5">
      <h2 class="mb-4">All Comments</h2>
    <div class="row">
        @foreach($comments as $comment)
            <div class="col-md-6 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <strong>Post:</strong> {{ $comment->post->title }}
                    </div>
                    <div class="card-body">
                        <p><strong>Poster:</strong> {{ $comment->post->user->name ?? 'Unknown Poster' }}</p>
                        <p><strong>Commenter:</strong> {{ $comment->user->name ?? 'Guest' }}</p>
                        <p class="mt-2"><strong>Comment:</strong> {{ $comment->content }}</p>
                    </div>
                    <div class="card-footer text-muted">
                        Commented on: {{ $comment->created_at->format('d M Y, h:i A') }}
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
