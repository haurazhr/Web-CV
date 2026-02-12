@extends('admin.layout.main')

@section('content')

<h2 class="page-title">Languages</h2>

{{-- ADD LANGUAGE --}}
<div class="cms-card language-add">
  <form method="POST"
        action="{{ route('admin.language.store') }}"
        class="language-add-row">
    @csrf

    <input type="text"
           name="name"
           placeholder="Language"
           required>

    <input type="number"
           name="level"
           placeholder="%"
           min="0"
           max="100"
           required>

    {{-- <input type="number"
           name="order"
           placeholder="Order"> --}}

    <button class="btn primary">Add</button>
  </form>
</div>

{{-- LIST LANGUAGE --}}
<div class="cms-card language-card">

  @foreach($languages as $lang)
    <div class="language-row">

      {{-- INFO --}}
      <div class="lang-info">
        <strong>{{ $lang->name }}</strong>
        <span class="muted">{{ $lang->level }}%</span>
      </div>

      {{-- EDIT --}}
      <form method="POST"
            action="{{ route('admin.language.update',$lang) }}"
            class="lang-edit">
        @csrf
        @method('PUT')

        <input type="number"
               name="level"
               value="{{ $lang->level }}"
               min="0"
               max="100">

        <input type="hidden" name="name" value="{{ $lang->name }}">
        <input type="hidden" name="order" value="{{ $lang->order }}">

        <button class="icon-btn save" title="Update level">
  <svg xmlns="http://www.w3.org/2000/svg"
       width="18" height="18"
       viewBox="0 0 24 24"
       fill="none"
       stroke="currentColor"
       stroke-width="2"
       stroke-linecap="round"
       stroke-linejoin="round">
    <path d="M12 20h9"/>
    <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/>
  </svg>
</button>

      </form>

      {{-- DELETE --}}
      <form method="POST"
      action="{{ route('admin.language.destroy',$lang) }}"
      onsubmit="return confirm('Yakin mau hapus {{ $lang->name }}?')">
  @csrf
  @method('DELETE')

  <button type="submit" class="icon-btn danger" title="Delete">
    <svg xmlns="http://www.w3.org/2000/svg"
         width="18" height="18"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
      <polyline points="3 6 5 6 21 6"/>
      <path d="M19 6l-1 14H6L5 6"/>
      <path d="M10 11v6"/>
      <path d="M14 11v6"/>
      <path d="M9 6V4h6v2"/>
    </svg>
  </button>
</form>


    </div>
  @endforeach

</div>

@endsection
