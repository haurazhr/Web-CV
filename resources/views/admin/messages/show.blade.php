@extends('admin.layout.main')

@section('content')
<div class="form-wrapper">
  <h2>{{ $message->subject ?? 'Message' }}</h2>
  <p class="text-muted">{{ $message->name }} • {{ $message->email }}</p>

  <div class="form-card">
    <p style="white-space: pre-line;">
      {{ $message->message }}
    </p>
  </div>

  <div class="form-actions">
    <a href="{{ route('admin.messages.index') }}" class="btn">Back</a>
  </div>
</div>
@endsection
