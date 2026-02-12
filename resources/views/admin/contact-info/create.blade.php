@extends('admin.layout.main')

@section('content')

<div class="page-header">
  <div>
    <h1>Add Contact</h1>
    <p class="text-muted">Create new contact info</p>
  </div>
</div>

<div class="form-wrapper">

  <div class="form-card">

    <form method="POST"
          action="{{ route('admin.contact-info.store') }}"
          enctype="multipart/form-data">

      @csrf

      <div class="form-group">
        <label>Upload Icon</label>
        <input type="file" name="icon" required>
      </div>

      <div class="form-group">
        <label>Label</label>
        <input type="text" name="label" required>
      </div>

      <div class="form-group">
        <label>Link</label>
        <input type="text" name="value" required>
      </div>

      <div class="form-group">
        <label>Extra</label>
        <input type="text" name="extra">
      </div>

      <div class="form-group">
        <label>Order</label>
        <input type="number" name="order">
      </div>

      <div class="form-actions">
        <a href="{{ route('admin.contact-info.index') }}" class="btn">
          Cancel
        </a>

        <button type="submit" class="btn primary">
          Save Contact
        </button>
      </div>

    </form>

  </div>

</div>

@endsection
