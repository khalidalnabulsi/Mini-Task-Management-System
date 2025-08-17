@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
  <div class="card-body">
    <h4 class="mb-3">Edit Task</h4>

    <form method="POST" action="{{ route('tasks.update',$task) }}" class="row g-3">
      @csrf @method('PUT')

      <div class="col-12">
        <label class="form-label">Task Name</label>
        <input type="text" name="name" class="form-control" required value="{{ old('name',$task->name) }}">
        @error('name') <div class="text-danger small">{{ $message }}</div> @enderror
      </div>

      <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description',$task->description) }}</textarea>
      </div>

      <div class="col-12 form-check">
        <input type="checkbox" class="form-check-input" id="completed" name="completed" value="1"
               @checked(old('completed',$task->completed))>
        <label class="form-check-label" for="completed">Completed</label>
      </div>

      <div class="col-12 d-flex gap-2">
        <button class="btn btn-primary">Update Task</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-outline-secondary">Back</a>
      </div>
    </form>
  </div>
</div>
@endsection
