@extends('admin.layout.main')

@section('content')

<h2 class="page-title">Education</h2>

{{-- FORM ADD EDUCATION --}}
@include('admin.education.form')

{{-- LIST EDUCATION --}}
<div class="cms-card">

  @foreach($educations as $edu)
    <div class="cms-row">

      <div class="cms-info">
        <img src="{{ asset('storage/'.$edu->logo) }}" class="preview-sm">

        <div>
          <strong>{{ $edu->school }}</strong>
          <p class="muted">{{ $edu->major }}</p>
        </div>
      </div>

      <form method="POST"
      action="{{ route('admin.education.destroy',$edu) }}"
      onsubmit="return confirm('Yakin mau hapus data ini?')">
  @csrf
  @method('DELETE')

  <button class="icon-btn danger">🗑</button>
</form>


    </div>
  @endforeach

</div>

@endsection
