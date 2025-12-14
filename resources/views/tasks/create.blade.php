@extends('layouts.app')
@section('content')
<h2>Add new Task</h2>
<form method="POST" action="{{ route('tasks.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label>Title</label>
        <input name="title" type="text" 
               class="form-control @error('title') is-invalid @enderror" 
               value="{{ old('title') }}">
        @error('title')
            <div style="color: red">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label>Description</label>
        <textarea name="desc" 
                  class="form-control @error('desc') is-invalid @enderror">{{ old('desc') }}</textarea>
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
    </div>

    <button class="btn btn-primary mt-3" type="submit">SAVE</button>        
</form>      
@endsection
