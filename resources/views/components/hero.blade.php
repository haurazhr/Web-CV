<section class="hero" id="home">
  <div class="hero-container">

    <div class="hero-text">
      <span class="badge">{{ $home->badge ?? 'HELLO THERE!' }}</span>

      <h1>
        I'm <span class="name">{{ $home->name ?? 'Haura Zahra' }}</span>
      </h1>

      <p class="subtitle">
        {{ $home->subtitle ?? 'Web & Mobile Developer who enjoys building clean and meaningful digital solutions.' }}
      </p>

      <div class="hero-buttons">
        @if(!empty($home?->cv_file))
          <a href="{{ asset('storage/'.$home->cv_file) }}" download class="btn primary">
            Get to know me
          </a>
        @endif

        <a href="#projects" class="btn outline">View My Projects</a>
      </div>
    </div>

    <div class="hero-image">
      <div class="circle">
        <img
          src="{{ !empty($home?->profile_image)
            ? asset('storage/'.$home->profile_image)
            : asset('assets/img/profile.png') }}"
          alt="Profile"
        >
      </div>

      <span class="bubble b1"></span>
      <span class="bubble b2"></span>
      <span class="bubble b3"></span>
      <span class="spark s1">✦</span>
      <span class="spark s2">✦</span>
    </div>

  </div>
</section>
