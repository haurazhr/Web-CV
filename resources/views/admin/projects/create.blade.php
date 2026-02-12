@extends('admin.layout.main')

@section('title','Add Project')

@section('content')
  <div class="form-wrapper">
    <h1>Add New Project</h1>
    <p class="text-muted">Fill project information below</p>

    <form method="POST"
          action="{{ route('admin.projects.store') }}"
          enctype="multipart/form-data"
          class="form-card">

      @csrf

      <div class="form-group">
        <label>Project Title</label>
        <input type="text" name="title" required>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" required></textarea>
      </div>

      <div class="form-group">
        <label>Image</label>
        <input type="file" name="image" required>
      </div>

      <div class="form-group">
        <label>Tech Stack <small>(comma separated)</small></label>
        <input type="text" name="tech" placeholder="Laravel, MySQL, Blade">
      </div>

      <div class="form-group">
        <label>Demo URL</label>
        <input type="text" name="demo">
      </div>

      <div class="form-group">
        <label>Github URL</label>
        <input type="text" name="github">
      </div>

      <div class="form-actions">
        <a href="{{ route('admin.projects.index') }}" class="btn danger">
          Cancel
        </a>
        <button class="btn primary">
          Save Project
        </button>
      </div>

    </form>
  </div>
@endsection
