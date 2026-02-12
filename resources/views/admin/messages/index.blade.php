@extends('admin.layout.main')

@section('content')
<div class="projects-header">
  <div>
    <h2>Messages</h2>
    <p class="text-muted">Messages from contact form</p>
  </div>
</div>

<div class="projects-grid">
  @foreach($messages as $msg)
    <div class="project-card-admin">
      <div class="project-body">
        <h4>{{ $msg->name }}</h4>
        <p class="text-muted">{{ $msg->email }}</p>
        <p>{{ Str::limit($msg->message, 80) }}</p>

        <div class="project-actions">
          <a href="{{ route('admin.messages.show', $msg) }}" class="btn primary">
            View
          </a>

          <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}">
            @csrf @method('DELETE')
            <button class="btn danger">Delete</button>
          </form>
        </div>
      </div>
    </div>
  @endforeach
</div>
@endsection
