@extends('layouts.app')
@section('title',$course->title)
@section('content')
<h3>{{ $course->title }}</h3>
<p class="small-muted">{{ $course->description }}</p>
@if($course->modules->count())
  @foreach($course->modules as $i => $module)
    <div class="module-card mb-2">
      <h5>Module {{ $i+1 }} - {{ $module->title }}</h5>
      <p class="small-muted">{{ $module->description }}</p>
      @foreach($module->contents as $j => $content)
        <div class="content-card">
          <strong>{{ $j+1 }}. {{ $content->title }}</strong>
          <div class="small-muted">Type: {{ $content->video_source_type ?? 'N/A' }} | URL: {{ $content->video_url ?? '—' }} | Length: {{ $content->length ?? '—' }}</div>
        </div>
      @endforeach
    </div>
  @endforeach
@else
  <div class="alert alert-info">No modules yet</div>
@endif

<div class="mt-3">
  <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit</a>
  <a href="{{ route('courses.index') }}" class="btn btn-secondary">Back</a>
</div>
@endsection
