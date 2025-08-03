@extends('layouts.app')

@section("content")
<div class="container">
    <h1> Add new todo</h1>
    <form method="POST" action="{{ route("todos.store") }}">
        @csrf
        <div class="form-group">
        <label for="title">Title *</label>
        <input type="text" class="form-control @error('title') is-invalid @enderror" 
               id="title" name="title" value="{{ old('title') }}" required>
        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
        </div>
        <br/>

        <div class="form-group">
            <label for="description">Description: </label>
            <textarea type='text' class="form-control" id='description' name='description' rows='3'> </textarea>
        </div>
        <br/>
        <button class='btn btn-submit btn-success' type='submit'>Submit</button>
    </form>
</div>


@endsection