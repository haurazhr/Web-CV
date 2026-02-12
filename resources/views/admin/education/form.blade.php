<form method="POST"
      action="{{ route('admin.education.store') }}"
      enctype="multipart/form-data"
      class="form-card">

  @csrf

  <div class="form-grid">

    <div class="form-group">
      <label>School Name</label>
      <input type="text" name="school"
             placeholder="e.g. Politeknik Negeri Padang"
             required>
    </div>

    <div class="form-group">
      <label>Major</label>
      <input type="text" name="major"
             placeholder="e.g. Information Technology"
             required>
    </div>

    <div class="form-group">
      <label>Logo</label>
      <input type="file"
             name="logo"
             accept="image/*"
             required>
    </div>
{{-- 
    <div class="form-group">
      <label>Order (optional)</label>
      <input type="number"
             name="order"
             placeholder="Auto if empty">
    </div> --}}

  </div>

  <button type="submit" class="btn primary">
    Add Education
  </button>
</form>
