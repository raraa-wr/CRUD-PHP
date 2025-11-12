@extends('layouts.app')

@section('content')
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Notes</h1>
    <a href="{{ route('notes.create') }}" class="btn btn-primary">New Note</a>
  </div>

  @if($notes->isEmpty())
    <p>No notes yet.</p>
  @else
    <div class="list-group">
      @foreach($notes as $note)
        <div class="list-group-item">
          <div class="d-flex w-100 justify-content-between">
            <h5 class="mb-1">{{ $note->title }}</h5>
            <small>{{ $note->created_at->diffForHumans() }}</small>
          </div>
          <p class="mb-1">{{ $note->body }}</p>
          <div class="mt-2">
            <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="{{ route('notes.destroy', $note) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this note?');">
              @csrf
              @method('DELETE')
              <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
          </div>
        </div>
      @endforeach
    </div>
  @endif

@endsection
