@extends('admin.layout.main')

@section('content')

<div class="table-header">
  <h2>Tech Stack</h2>

  <a href="{{ route('admin.tech.create') }}" class="btn-add">
    + Add Tech
  </a>
</div>


<div class="table-box">
  <table class="clean-table">
    <thead>
      <tr>
        <th width="80">Icon</th>
        <th>Name</th>
        <th>Category</th>
        <th width="120">Action</th>
      </tr>
    </thead>

    <tbody>
      @forelse($techs as $tech)
        <tr>
          <td>
            <img src="{{ asset('storage/'.$tech->icon) }}"
                 class="tech-icon"
                 alt="{{ $tech->name }}">
          </td>

          <td>{{ $tech->name }}</td>

          <td>
            {{ ucfirst($tech->category) }}
          </td>

          <td>
            <form method="POST"
                  action="{{ route('admin.tech.destroy',$tech) }}"
                  onsubmit="return confirm('Delete this tech?')">
              @csrf
              @method('DELETE')

              <button class="btn-delete">
                Delete
              </button>
            </form>
          </td>
        </tr>
      @empty
        <tr>
          <td colspan="4" class="empty-text">
            No tech data yet.
          </td>
        </tr>
      @endforelse
    </tbody>
  </table>
</div>

@endsection
