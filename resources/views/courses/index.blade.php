@extends('layouts.app')
@section('title','Courses')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h3>Courses</h3>
  <a href="{{ route('courses.create') }}" class="btn btn-blue">New Course</a>
</div>

<table class="table table-dark table-striped">
  <thead>
    <tr><th>Title</th><th>Modules</th><th>Created</th><th>Actions</th></tr>
  </thead>
  <tbody>
  @foreach($courses as $course)
    <tr>
      <td>{{ $course->title }}</td>
      <td>{{ $course->modules_count }}</td>
      <td>{{ $course->created_at->format('Y-m-d') }}</td>
      <td>
        <a href="{{ route('courses.show',$course) }}" class="btn btn-sm btn-secondary">View</a>
        <a href="{{ route('courses.edit',$course) }}" class="btn btn-sm btn-primary">Edit</a>
        <form action="{{ route('courses.destroy',$course) }}" method="POST" style="display:inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-red" onclick="return confirm('Delete?')">Delete</button>
        </form>
      </td>
    </tr>
  @endforeach
  </tbody>
</table>

{{ $courses->links() }}
@endsection
