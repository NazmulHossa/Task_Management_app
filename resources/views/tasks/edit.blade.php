@extends('layouts.app')
@section('content')
    <h2>Edit Task</h2>

    <form method="POST" action="{{ route('tasks.update', $task->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Title</label>
            <input name="title" type="text" 
                   class="form-control @error('title') is-invalid @enderror" 
                   value="{{ old('title', $task->title) }}">
            @error('title') 
                <div style="color: red">{{ $message }}</div> 
            @enderror
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="desc" 
                      class="form-control @error('desc') is-invalid @enderror">{{ old('desc', $task->description) }}</textarea>
            @error('desc') 
                <div style="color: red">{{ $message }}</div> 
            @enderror
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input name="img" type="file" 
                   class="form-control @error('img') is-invalid @enderror">
            @error('img') 
                <div style="color: red">{{ $message }}</div> 
            @enderror

            {{-- Show existing image preview --}}
            @if($task->image)
                <div class="mt-2">
                    <img src="{{ asset('storage/'.$task->image) }}" alt="Task Image" width="120" class="img-thumbnail">
                </div>
            @endif
        </div>

        <button class="btn btn-primary mt-3" type="submit">UPDATE</button>
    </form>
@endsection
