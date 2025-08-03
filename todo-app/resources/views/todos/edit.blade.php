@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit TODO</h1>
    <form action="{{ route('todos.update', $todo) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ $todo->title }}" required>
        </div>
        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3">{{ $todo->description }}</textarea>
        </div>
        <div class="form-group form-check">
            <input type="hidden" name="completed" value="0">
            <input type="checkbox" class="form-check-input" id="completed" name="completed" value="1" 
                {{ $todo->completed ? 'checked' : '' }}>
            <label class="form-check-label" for="completed">Completed</label>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection