@extends('admin.layout.main')

@section('title', 'Dashboard')

@section('content')

<div class="dashboard-wrapper">

  <div class="dashboard-top">
    <div>
      <h1>Dashboard</h1>
      <p class="text-muted">
        Welcome back, {{ auth('admin')->user()->name }}
      </p>
    </div>
  </div>

  <div class="stats-grid">

  <div class="stat-card">
    <div class="stat-title">Home</div>
    <div class="stat-value">1</div>
    <a href="{{ route('admin.home.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">About</div>
    <div class="stat-value">1</div>
    <a href="{{ route('admin.about.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">Education</div>
    <div class="stat-value">{{ $educationCount }}</div>
    <a href="{{ route('admin.education.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">Projects</div>
    <div class="stat-value">{{ $projectCount }}</div>
    <a href="{{ route('admin.projects.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">Tools</div>
    <div class="stat-value">{{ $techCount }}</div>
    <a href="{{ route('admin.tech.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">Languages</div>
    <div class="stat-value">{{ $languageCount }}</div>
    <a href="{{ route('admin.language.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">Contact Info</div>
    <div class="stat-value">{{ $contactCount }}</div>
    <a href="{{ route('admin.contact-info.index') }}" class="stat-link">
      Manage →
    </a>
  </div>

  <div class="stat-card">
    <div class="stat-title">Messages</div>
    <div class="stat-value">{{ $messageCount }}</div>
    <a href="{{ route('admin.messages.index') }}" class="stat-link">
      View →
    </a>
  </div>

</div>

</div>

@endsection
