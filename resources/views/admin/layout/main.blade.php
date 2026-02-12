<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">

  <title>@yield('title', 'Admin Panel')</title>

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

  <!-- Admin CSS -->
  <link rel="stylesheet" href="{{ asset('assets/css/admin.css') }}">
</head>

<body>

  <div class="admin-wrapper">

    {{-- SIDEBAR --}}
    @include('admin.layout.sidebar')

    <div class="admin-main">

      <div class="admin-navbar">
        Welcome, {{ auth('admin')->user()->name }}
      </div>

      <main class="admin-content">

        {{-- GLOBAL ALERT --}}
        @if(session('success') || session('error'))
          <div id="global-alert"
               class="alert {{ session('success') ? 'alert-success' : 'alert-danger' }}">
            {{ session('success') ?? session('error') }}
          </div>
        @endif

        @yield('content')

      </main>

    </div>

  </div>

  {{-- AUTO HIDE ALERT --}}
  <script>
    setTimeout(() => {
      const alert = document.getElementById('global-alert');
      if (alert) {
        setTimeout(() => alert.remove(), 500);
      }
    }, 3000);
  </script>

</body>
</html>
