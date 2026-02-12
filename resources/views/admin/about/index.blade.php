@extends('admin.layout.main')

@section('content')

<h2 class="page-title">About Section</h2>

<div class="cms-card">

  <div class="cms-row">
    <div>
      <small>Title</small>
      <p>{{ $about->title }}</p>
    </div>
    <button class="edit-btn" onclick="openModal('title','{{ $about->title }}')">
      ✎
    </button>
  </div>

  <div class="cms-row">
    <div>
      <small>Description</small>
      <p class="muted">{{ $about->description }}</p>
    </div>
    <button class="edit-btn" onclick="openModal('description',`{{ $about->description }}`)">
      ✎
    </button>
  </div>

  @for($i=1; $i<=3; $i++)
    <div class="cms-row">
      <div>
        <small>Point {{ $i }}</small>
        <p>{{ $about->{'point_'.$i} }}</p>
      </div>
      <button class="edit-btn"
        onclick="openModal('point_{{ $i }}','{{ $about->{'point_'.$i} }}')">
        ✎
      </button>
    </div>
  @endfor

  <div class="cms-row">
    <div>
      <small>Photo</small><br>
      <img src="{{ asset('storage/'.$about->photo) }}" class="preview">
    </div>
    <button class="edit-btn" onclick="openModal('photo')">✎</button>
  </div>

</div>

@include('admin.about.modal')

<script>
function openModal(field, value = '') {
  document.getElementById('field').value = field

  let html = ''

  if (field === 'description') {
    html = `<textarea name="value" rows="5">${value}</textarea>`
  }
  else if (field === 'photo') {
    html = `<input type="file" name="photo">`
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
