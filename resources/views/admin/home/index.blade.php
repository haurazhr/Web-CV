@extends('admin.layout.main')

@section('content')

<h2 class="page-title">Home Section</h2>

<div class="cms-card">

  {{-- BADGE --}}
  <div class="cms-row">
    <div>
      <small>Badge</small>
      <p>{{ $home->badge }}</p>
    </div>
    <button class="edit-btn" onclick="openModal('badge','{{ $home->badge }}')">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
      </svg>
    </button>
  </div>

  {{-- NAME --}}
  <div class="cms-row">
    <div>
      <small>Name</small>
      <p>{{ $home->name }}</p>
    </div>
    <button class="edit-btn" onclick="openModal('name','{{ $home->name }}')">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
      </svg>
    </button>
  </div>

  {{-- SUBTITLE --}}
  <div class="cms-row">
    <div>
      <small>Subtitle</small>
      <p class="muted">{{ $home->subtitle }}</p>
    </div>
    <button class="edit-btn" onclick="openModal('subtitle',`{{ $home->subtitle }}`)">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
      </svg>
    </button>
  </div>

  {{-- IMAGE --}}
  <div class="cms-row">
    <div>
      <small>Profile Image</small><br>
      <img src="{{ asset('storage/'.$home->profile_image) }}" class="preview">
    </div>
    <button class="edit-btn" onclick="openModal('profile_image')">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
      </svg>
    </button>
  </div>

  {{-- CV --}}
  <div class="cms-row">
    <div>
      <small>CV File</small><br>
      <a href="{{ asset('storage/'.$home->cv_file) }}" target="_blank">Download CV</a>
    </div>
    <button class="edit-btn" onclick="openModal('cv_file')">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
        fill="none" stroke="currentColor" stroke-width="2"
        stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 20h9"/>
        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
      </svg>
    </button>
  </div>

</div>

@include('admin.home.modal')

<script>
function openModal(field, value = '') {
  document.getElementById('field').value = field

  let html = ''

  if (field === 'subtitle') {
    html = `<textarea name="value" rows="5">${value}</textarea>`
  } 
  else if (field === 'profile_image' || field === 'cv_file') {
    html = `<input type="file" name="${field}">`
  } 
  else {
    html = `<input type="text" name="value" value="${value}">`
  }

  document.getElementById('field-input').innerHTML = html
  document.getElementById('editModal').classList.add('show')
}

function closeModal() {
  document.getElementById('editModal').classList.remove('show')
}
</script>
@endsection
