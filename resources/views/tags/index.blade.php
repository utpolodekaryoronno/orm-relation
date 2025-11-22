@extends('layouts.app')
@section('content')

    <div class="row justify-content-center">
        <div class="col-md-6">
             <h2 class="">All Tags</h2>
            <a class="text-center btn btn-primary"  href="{{ route('tags.create') }}">Create New Tag</a>
            <a class="text-center btn btn-primary"  href="{{ route('home') }}">Go Home</a>

            @include('layoutMessage.message')

            <ul class="list-group mt-4">
                @foreach($tags as $tag)
                    <li>
                        {{ $tag->name }}
                        <a href="{{ route('tags.edit', $tag->id) }}">Edit</a>
                        <form action="{{ route('tags.destroy', $tag->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
