<div class="modal" id="editModal">
  <form method="POST"
        action="{{ route('admin.about.update') }}"
        enctype="multipart/form-data"
        class="modal-box">

    @csrf
    <input type="hidden" name="field" id="field">

    <div id="field-input"></div>

    <div class="modal-actions">
      <button class="btn primary">Save</button>
      <button type="button" class="btn outline" onclick="closeModal()">Cancel</button>
    </div>
  </form>
</div>
