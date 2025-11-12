@extends('layouts.app')

@section('content')
  <h1>Edit Note</h1>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ route('notes.update', $note) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input type="text" name="title" class="form-control" value="{{ old('title', $note->title) }}" required>
    </div>
    <div class="mb-3">
      <label class="form-label">Body</label>
      <textarea name="body" class="form-control" rows="4">{{ old('body', $note->body) }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
    <a href="{{ route('notes.index') }}" class="btn btn-link">Cancel</a>
  </form>

@endsection
