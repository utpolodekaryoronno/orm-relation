@extends('layouts.app')
@section('title', 'Profile')


@section('content')
<div class="container">

    <div class="text-center">
        <h1>Profile</h1>
        <a href="{{ route('profiles.create') }}" class="btn btn-primary mb-3">+ Add Profile</a>
    </div>

</div>
@endsection
