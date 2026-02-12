@extends('admin.layout.main')

@section('content')

<div class="page-header">
  <div>
    <h2>Add Tech</h2>
    <p class="text-muted">Add new technology</p>
  </div>
</div>

<div class="form-card">
  <form method="POST"
        action="{{ route('admin.tech.store') }}"
        enctype="multipart/form-data">
    @csrf

    <div class="form-group">
      <label>Icon</label>
      <input type="file" name="icon" required>
    </div>

    <div class="form-group">
      <label>Name</label>
      <input type="text" name="name" required>
    </div>

    <div class="form-group">
  <label>Category</label>
  <select name="category" required>
    <option value="">-- Select Category --</option>
    <option value="tool">Tool</option>
    <option value="programming_language">Programming Language</option>
    <option value="framework">Framework</option>
  </select>
</div>


    {{-- <div class="form-group">
      <label>Order</label>
      <input type="number" name="order">
    </div> --}}

    <div class="form-actions">
      <a href="{{ route('admin.tech.index') }}" class="btn">
        Cancel
      </a>
      <button type="submit" class="btn primary">
        Save Tech
      </button>
    </div>
  </form>
</div>

@endsection
