@extends('layouts.app')
@section('content')
    <h2>Task List</h2>

    @if(session('success'))
        <div class="alert alert-success">{{session('success')}}</div>
    @endif
    <a href="{{route('tasks.create')}}" class="btn btn-success">Add Task</a>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Description</th>
            <th>Image</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
       @foreach($tasks as $task)
<tr>
    <td>{{ $task->id }}</td>
    <td>{{ $task->title }}</td>
    <td>{{ $task->description }}</td>
   <td>
    @if($task->image)
        <img src="{{ asset('storage/' . $task->image) }}" alt="Task Image" width="100">
    @else
        <span class="text-muted">No Image</span>
    @endif
</td>

    <td>
        <a href="{{ route('tasks.editPage', $task->id) }}" class="btn btn-primary">Edit</a>
        <form method="POST" action="{{ route('tasks.destroy', $task->id) }}" style="display: inline-block">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger" onclick="return confirm('Do you wanna delete ?')">DELETE</button>
        </form>
    </td>
</tr>
@endforeach

        </tbody>
    </table>
@endsection


