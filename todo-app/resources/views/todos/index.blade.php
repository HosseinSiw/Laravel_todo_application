@extends("layouts.app")

@section("content")

<div class='container'>
    <h1>Todo list</h1>
    <a href="{{ route('todos.create') }}" class="btn btn-primary mb-3 btn-info">Add New</a>
</div>

@if (session('success'))
<div class='alert alert-success'>
    {{ session('success') }}
</div>

@endif
<table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($todos as $todo)
            <tr>
                <td>{{ $todo->title }}</td>
                {{-- <td>{{ $todo->completed ? 'Completed' : 'Pending' }}</td> --}}
                @if ( $todo->completed )
                    <td>Completed</td>
                @else
                    <td>Pending</td>
                @endif
                <td>
                    <a href="{{ route('todos.show', $todo) }}" class="btn btn-info">View</a>
                    <a href="{{ route('todos.edit', $todo) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('todos.destroy', $todo) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <div class="d-flex justify-content-center mt-4">
    {{ $todos->links() }}
    </div>
</div>


@endsection