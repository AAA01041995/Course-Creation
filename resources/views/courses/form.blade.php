@php
  $modules = old('modules', $course ? $course->modules->map(function($m){
    return [
      'title' => $m->title,
      'description' => $m->description,
      'contents' => $m->contents->map(function($c){
        return [
          'title'=>$c->title,'video_source_type'=>$c->video_source_type,'video_url'=>$c->video_url,'length'=>$c->length
        ];
      })->toArray()
    ];
  })->toArray() : []);
@endphp

<div class="mb-3">
  <label class="form-label small-muted">Course Title</label>
  <input name="title" class="form-control" value="{{ old('title', $course->title ?? '') }}" required>
</div>

<div class="mb-3">
  <label class="form-label small-muted">Feature Video (URL)</label>
  <input name="feature_video" class="form-control" value="{{ old('feature_video', $course->feature_video ?? '') }}">
</div>

<div class="mb-3">
  <label class="form-label small-muted">Description</label>
  <textarea name="description" class="form-control" rows="3">{{ old('description', $course->description ?? '') }}</textarea>
</div>

<hr>
<div>
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h5>Modules</h5>
    <button type="button" id="addModuleBtn" class="btn btn-sm btn-blue">Add Module +</button>
  </div>

  <div id="modulesContainer">
    <!-- modules will be injected here by JS -->
  </div>
</div>

<!-- Hidden template for module and content -->
<template id="moduleTemplate">
  <div class="module-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <strong class="module-label">Module</strong>
      <div>
        <button type="button" class="btn btn-sm btn-secondary toggle-module">Toggle</button>
        <button type="button" class="btn btn-sm btn-red remove-module">Remove</button>
      </div>
    </div>

    <div class="mb-2">
      <input type="text" name="__MODULE_TITLE__" class="form-control module-title" placeholder="Module Title">
    </div>
    <div class="mb-2">
      <textarea name="__MODULE_DESC__" class="form-control module-desc" placeholder="Module Description"></textarea>
    </div>

    <div class="mb-2">
      <div class="d-flex justify-content-between align-items-center">
        <strong>Contents</strong>
        <button type="button" class="btn btn-sm btn-blue add-content-btn">Add Content +</button>
      </div>
      <div class="contents-list mt-2"></div>
    </div>
  </div>
</template>

<template id="contentTemplate">
  <div class="content-card">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div><strong class="content-label">Content</strong></div>
      <div>
        <button type="button" class="btn btn-sm btn-secondary toggle-content">Toggle</button>
        <button type="button" class="btn btn-sm btn-red remove-content">Remove</button>
      </div>
    </div>

    <div class="mb-2">
      <input type="text" name="__CONTENT_TITLE__" class="form-control content-title" placeholder="Content Title">
    </div>
    <div class="row g-2">
      <div class="col-md-4">
        <select name="__CONTENT_TYPE__" class="form-control content-type">
          <option value="">Video Source Type</option>
          <option value="youtube">YouTube</option>
          <option value="vimeo">Vimeo</option>
          <option value="upload">Upload</option>
        </select>
      </div>
      <div class="col-md-8">
        <input type="text" name="__CONTENT_URL__" class="form-control content-url" placeholder="Video URL or file path">
      </div>
    </div>
    <div class="mt-2">
      <input type="text" name="__CONTENT_LENGTH__" class="form-control content-length" placeholder="HH:MM:SS">
    </div>
  </div>
</template>
