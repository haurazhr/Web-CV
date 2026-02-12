

<section class="tools" id="tools">
  <h2 class="tools-title">Tools and Skills</h2>

  <div class="tools-cards">

    {{-- PROGRAMMING LANGUAGE --}}
    <div class="tool-card">
      <div class="tool-icon">
        @forelse($techs->where('category','language') as $tech)
          <img 
            src="{{ asset('storage/'.$tech->icon) }}"
            alt="{{ $tech->name }}"
            title="{{ $tech->name }}"
            loading="lazy"
          >
        @empty
          <span class="text-muted">No data yet</span>
        @endforelse
      </div>
      <h3>Programming Language</h3>
      <p>The languages that I usually use.</p>
    </div>

    {{-- TOOLS --}}
    <div class="tool-card">
      <div class="tool-icon">
        @forelse($techs->where('category','tool') as $tech)
          <img 
            src="{{ asset('storage/'.$tech->icon) }}"
            alt="{{ $tech->name }}"
            title="{{ $tech->name }}"
            loading="lazy"
          >
        @empty
          <span class="text-muted">No data yet</span>
        @endforelse
      </div>
      <h3>Tools</h3>
      <p>The tools that I usually use.</p>
    </div>

    {{-- FRAMEWORK --}}
    <div class="tool-card">
      <div class="tool-icon">
        @forelse($techs->where('category','framework') as $tech)
          <img 
            src="{{ asset('storage/'.$tech->icon) }}"
            alt="{{ $tech->name }}"
            title="{{ $tech->name }}"
            loading="lazy"
          >
        @empty
          <span class="text-muted">No data yet</span>
        @endforelse
      </div>
      <h3>Framework</h3>
      <p>The framework that I usually use.</p>
    </div>

  </div>

  {{-- LANGUAGE SKILL --}}
  <div class="language-box">
  <h3>My Languages</h3>

  @forelse($languages as $lang)
    <div class="lang">
      <span>{{ $lang->name }}</span>

      <div class="bar">
        <div class="fill" style="width: {{ $lang->level }}%"></div>
        <span class="percent">{{ $lang->level }}%</span>
      </div>
    </div>
  @empty
    <p class="muted">No language data</p>
  @endforelse
</div>

</section>
