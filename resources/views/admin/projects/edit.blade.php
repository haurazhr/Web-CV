@extends('admin.layout.main')

@section('title','Edit Project')

@section('content')
  <div class="form-wrapper">
    <h1>Edit Project</h1>
    <p class="text-muted">Update project information</p>

    <form method="POST"
          action="{{ route('admin.projects.update',$project) }}"
          enctype="multipart/form-data"
          class="form-card">

      @csrf
      @method('PUT')

      <div class="form-group">
        <label>Project Title</label>
        <input type="text" name="title"
               value="{{ $project->title }}" required>
      </div>

      <div class="form-group">
        <label>Description</label>
        <textarea name="description" rows="4" required>
{{ $project->description }}
        </textarea>
      </div>

      <div class="form-group">
        <label>Current Image</label>
        <img src="{{ asset('storage/'.$project->image) }}"
             style="width:160px;border-radius:14px;margin-top:10px;">
      </div>

      <div class="form-group">
        <label>Change Image</label>
        <input type="file" name="image">
      </div>

      <div class="form-group">
        <label>Tech Stack</label>
        <input type="text" name="tech"
               value="{{ implode(',', $project->tech ?? []) }}">
      </div>

      <div class="form-group">
        <label>Demo URL</label>
        <input type="text" name="demo" value="{{ $project->demo }}">
      </div>

      <div class="form-group">
        <label>Github URL</label>
        <input type="text" name="github" value="{{ $project->github }}">
      </div>

      <div class="form-actions">
        <a href="{{ route('admin.projects.index') }}" class="btn danger">
          Cancel
        </a>
        <button class="btn primary">
          Update Project
        </button>
      </div>

    </form>
  </div>
@endsection
