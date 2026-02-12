<section class="about" id="about">
  <div class="about-container">

    <div class="about-left">
      <div class="about-photo">
        <img src="{{ asset('storage/'.$about->photo) }}">
        <div class="ring"></div>
      </div>

      <div class="tech-icons">
  <img src="{{ asset('assets/icons/php.png') }}" class="tech php">
  <img src="{{ asset('assets/icons/ikonkotlin.png') }}" class="tech kotlin">
  <img src="{{ asset('assets/icons/dart.png') }}" class="tech dart">
  <img src="{{ asset('assets/icons/flutter.png') }}" class="tech c">
</div>

    </div>

    <div class="about-right">
      <h2>{{ $about->title }}</h2>

<div class="about-card">
  <p>{{ $about->description }}</p>
  <ul>
    <li>{{ $about->point_1 }}</li>
    <li>{{ $about->point_2 }}</li>
    <li>{{ $about->point_3 }}</li>
  </ul>
</div>

    </div>

  </div>
</section>

<section class="education" id="education">
  <h2 class="edu-title">Education</h2>

  <div class="edu-list">

    @foreach($educations as $edu)
      <div class="edu-card">

        <div class="edu-left">
          <span class="edu-icon">📍</span>

          <div class="edu-text">
            <h3>{{ strtoupper($edu->school) }}</h3>
            <p>{{ $edu->major }}</p>
          </div>
        </div>

        @if($edu->logo)
          <img 
            class="edu-logo" 
            src="{{ asset('storage/'.$edu->logo) }}" 
            alt="{{ $edu->school }}"
          >
        @endif

      </div>
    @endforeach

  </div>
</section>
