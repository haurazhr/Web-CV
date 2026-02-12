<div class="cms-modal" id="editModal">
  <form method="POST" action="{{ route('admin.home.update') }}" enctype="multipart/form-data">
    @csrf
    <input class="form-card" type="hidden" name="field" id="field">

    <div id="field-input"></div>

    <div class="modal-actions">
      <button class="btn primary">Save</button>
      <button class="btn" type="button" onclick="closeModal()">Cancel</button>
    </div>
  </form>
</div>
