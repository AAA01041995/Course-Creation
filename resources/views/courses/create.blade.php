@extends('layouts.app')
@section('title','Create Course')
@section('content')
<h3>Create a Course</h3>
<form method="POST" action="{{ route('courses.store') }}" id="courseForm">
  @csrf
  @include('courses.form', ['course' => null])
  <div class="mt-3">
    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('courses.index') }}" class="btn btn-secondary">Cancel</a>
  </div>
</form>
@endsection
@push('scripts')
@include('courses.form-scripts')
@endpush
