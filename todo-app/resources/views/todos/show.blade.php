@extends('layouts.app')

@section('content')
<div class="container">
    <h1>{{ $todo->title }}</h1>
    <p>Status: {{ $todo->completed ? 'Completed' : 'Pending' }}</p>
    <p>Description: {{ $todo->description }}</p>
    <a href="{{ route('todos.edit', $todo) }}" class="btn btn-warning">Edit</a>
    <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger">Delete</button>
    </form>
</div>
@endsection