<aside class="admin-sidebar">

  <div class="sidebar-top">
    <div class="admin-logo">Haura<span>.</span></div>
  </div>

  <nav class="admin-nav">

    <a href="{{ route('admin.dashboard') }}"
       class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
      Dashboard
    </a>

    <a href="{{ route('admin.home.index') }}"
       class="nav-item {{ request()->routeIs('admin.home.*') ? 'active' : '' }}">
      Home
    </a>

    <a href="{{ route('admin.about.index') }}"
       class="nav-item {{ request()->routeIs('admin.about.*') ? 'active' : '' }}">
      About
    </a>

    <a href="{{ route('admin.education.index') }}"
       class="nav-item {{ request()->routeIs('admin.education.*') ? 'active' : '' }}">
      Education
    </a>

    <a href="{{ route('admin.projects.index') }}"
       class="nav-item {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
      Projects
    </a>

    <a href="{{ route('admin.tech.index') }}"
       class="nav-item {{ request()->routeIs('admin.tech.*') ? 'active' : '' }}">
      Tools
    </a>

    <a href="{{ route('admin.language.index') }}"
       class="nav-item {{ request()->routeIs('admin.language.*') ? 'active' : '' }}">
      Languages
    </a>

    <a href="{{ route('admin.contact-info.index') }}"
       class="nav-item {{ request()->routeIs('admin.contact-info.*') ? 'active' : '' }}">
      Contact Info
    </a>

    <a href="{{ route('admin.messages.index') }}"
       class="nav-item {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}">
      Messages
    </a>

  </nav>

  <div class="sidebar-bottom">
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button class="logout-btn">Logout</button>
    </form>
  </div>

</aside>
