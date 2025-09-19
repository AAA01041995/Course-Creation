@extends('layouts.app')
@section('title','Edit Course')
@section('content')
<h3>Edit Course</h3>
<form method="POST" action="{{ route('courses.update', $course) }}" id="courseForm">
  @csrf @method('PUT')
  @include('courses.form', ['course' => $course])
  <div class="mt-3">
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
  </div>
</form>
@endsection
@push('scripts')
@include('courses.form-scripts')
@endpush
