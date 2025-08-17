@extends('layouts.app')

@section('content')
<div class="card shadow-sm">
  <div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="m-0">Task List</h4>
      <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add Task</a>
    </div>

    <form method="GET" action="{{ route('tasks.index') }}" class="row g-2 mb-3">
      <div class="col-md-4 col-8">
        <input type="text" name="q" class="form-control" placeholder="Search tasks by name..." value="{{ $q }}">
      </div>
      <div class="col-md-2 col-4">
        <button class="btn btn-outline-primary w-100">Search</button>
      </div>
    </form>

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Name</th>
            <th>Description</th>
            <th class="text-center">Completed</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tasks as $task)
            <tr>
              <td class="fw-semibold">{{ $task->name }}</td>
              <td class="text-muted">{{ $task->description }}</td>
              <td class="text-center">
                @if($task->completed)
                  <span class="badge badge-complete">✓ Completed</span>
                @else
                  <span class="badge badge-pending">✗ Pending</span>
                @endif
              </td>
              <td class="text-end">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('tasks.edit',$task) }}">Edit</a>
                <form action="{{ route('tasks.destroy',$task) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Delete this task?')">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-outline-danger">Delete</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" class="text-center text-muted">No tasks found.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div>{{ $tasks->links() }}</div>
  </div>
</div>
@endsection
