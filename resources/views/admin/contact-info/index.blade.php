@extends('admin.layout.main')

@section('content')

<div class="page-header">
  <div>
    <h1>Contact Info</h1>
    <p class="text-muted">Manage your 4 contact items</p>
  </div>

  @if($contacts->count() < 4)
    <a href="{{ route('admin.contact-info.create') }}" class="btn primary">
      + Add Contact
    </a>
  @endif
</div>




<div class="cms-card table-card">

  <table class="cms-table">
    <thead>
      <tr>
        <th width="80">Icon</th>
        <th>Label</th>
        <th>Link</th>
        <th width="120">Action</th>
      </tr>
    </thead>

    <tbody>
      @forelse($contacts as $contact)
        <tr>

          <td>
            <img src="{{ asset('assets/icons/'.$contact->icon) }}"
                 width="30">
          </td>

          <td>{{ $contact->label }}</td>

          <td class="muted">
            {{ $contact->value }}
          </td>

          <td>
            <form method="POST"
                  action="{{ route('admin.contact-info.destroy',$contact) }}"
                  onsubmit="return confirm('Delete this contact?')">
              @csrf
              @method('DELETE')

              <button type="submit" class="action-link delete">
                Delete
              </button>
            </form>
          </td>

        </tr>
      @empty
        <tr>
          <td colspan="4" class="text-center muted">
            No contact info yet.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>

</div>

@endsection
