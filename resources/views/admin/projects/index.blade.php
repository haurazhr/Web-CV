{{-- @extends('admin.layout.main')

@section('title','Projects')

@section('content')
  <div class="projects-header">
    <div>
      <h1>Projects</h1>
      <p class="text-muted">Manage all your portfolio projects here</p>
    </div>

    <a href="{{ route('admin.projects.create') }}" class="btn primary">
      + New Project
    </a>
  </div>

  <div class="projects-grid">
    @forelse($projects as $project)
      <div class="project-card-admin">

        <div class="project-thumb">
          <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}">
        </div>

        <div class="project-body">
          <h3>{{ $project->title }}</h3>
          <p>{{ Str::limit($project->description, 90) }}</p>

          <div class="project-actions">
            <a href="{{ route('admin.projects.edit',$project) }}" class="btn primary">
              Edit
            </a>

            <form method="POST"
                  action="{{ route('admin.projects.destroy',$project) }}"
                  onsubmit="return confirm('Delete this project?')">
              @csrf
              @method('DELETE')
              <button class="btn danger">Delete</button>
            </form>
          </div>
        </div>

      </div>
    @empty
      <p>No projects yet.</p>
    @endforelse
  </div>
@endsection --}}

@extends('admin.layout.main')

@section('title','Projects')

@section('content')

<div class="page-header">
  <div>
    <h1>Projects</h1>
    <p class="text-muted">Manage all your portfolio projects here</p>
  </div>

  <a href="{{ route('admin.projects.create') }}" class="btn primary">
    + New Project
  </a>
</div>


<div class="cms-card table-card">

  <table class="cms-table">
    <thead>
      <tr>
        <th width="70">Image</th>
        <th>Title</th>
        <th>Description</th>
        <th width="160">Actions</th>
      </tr>
    </thead>

    <tbody>
      @forelse($projects as $project)
        <tr>

          <td>
            <img
              src="{{ asset('storage/'.$project->image) }}"
              class="table-thumb"
              alt="{{ $project->title }}"
            >
          </td>

          <td>
            <strong>{{ $project->title }}</strong>
          </td>

          <td class="muted">
            {{ Str::limit($project->description, 80) }}
          </td>

          <td>
            <div class="table-actions">
  <a href="{{ route('admin.projects.edit',$project) }}"
     class="action-link edit">
     Edit
  </a>

  <form method="POST"
        action="{{ route('admin.projects.destroy',$project) }}"
        onsubmit="return confirm('Delete this project?')">
    @csrf
    @method('DELETE')
    <button class="action-link delete">
      Delete
    </button>
  </form>
</div>

          </td>

        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center muted">
            No projects yet.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

</div>

@endsection
