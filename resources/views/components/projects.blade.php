<section class="projects" id="projects">
  <h2 class="projects-title">My Projects</h2>

  <div class="projects-slider">

    @forelse($projects as $project)
      <article 
  class="project-card web"
  data-image="{{ asset('storage/'.$project->image) }}"
  data-title="{{ $project->title }}"
  data-desc="{{ $project->description }}"
  data-tech='@json($project->tech ?? [])'
  data-github="{{ $project->github ?? '#' }}"
>
  <div class="project-frame">
    <img src="{{ asset('storage/'.$project->image) }}" alt="{{ $project->title }}">
  </div>

  <h3>{{ $project->title }}</h3>
  <p>{{ \Illuminate\Support\Str::limit($project->description, 80) }}</p>
</article>

    @empty
      <p>No projects available yet.</p>
    @endforelse

  </div>
</section>


<div class="project-modal" id="projectModal">
  <div class="modal-content">
    <button class="modal-close" onclick="closeProject()">×</button>

    <img id="modalImage">
    <h3 id="modalTitle"></h3>
    <p id="modalDesc"></p>

    <div class="modal-tech" id="modalTech"></div>

    

    <div class="modal-actions">
      <a id="modalGithub" target="_blank">Source Code</a>
    </div>
  </div>
</div>




 {{-- <!-- ================= PROJECTS SECTION ================= -->
<section class="projects" id="projects">
  <div class="projects-container">
    
    <!-- Section Title -->
    <div class="projects-header">
      <h2 class="projects-title">My Projects</h2>
      <div class="projects-subtitle">Crafted with passion and precision</div>
    </div>

    <!-- Projects Grid/Slider -->
    <div class="projects-slider">
      
      @forelse($projects as $project)
        <article class="project-card {{ $project->type ?? 'web' }}"
          onclick="openProject({
            image: '{{ asset('storage/'.$project->image) }}',
            title: '{{ $project->title }}',
            desc: '{{ $project->description }}',
            tech: {!! json_encode($project->tech ?? []) !!},
            demo: '{{ $project->demo ?? '#' }}',
            github: '{{ $project->github ?? '#' }}'
          })">

          <!-- Project Frame with Hover Effects -->
          <div class="project-frame">
            <div class="frame-glow"></div>
            <div class="frame-inner">
              <img src="{{ asset('storage/'.$project->image) }}" 
                   alt="{{ $project->title }}" 
                   loading="lazy">
            </div>
            
            <!-- Hover Overlay -->
            <div class="project-overlay">
              <div class="overlay-content">
                <span class="view-project">View Project</span>
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M7.5 15L12.5 10L7.5 5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
              </div>
            </div>
          </div>

          <!-- Project Info -->
          <div class="project-info">
            <h3 class="project-name">{{ $project->title }}</h3>
            <p class="project-desc">{{ \Illuminate\Support\Str::limit($project->description, 85) }}</p>
            
            <!-- Tech Stack Pills (Optional) -->
            @if(isset($project->tech) && count($project->tech) > 0)
              <div class="project-tech">
                @foreach(array_slice($project->tech, 0, 3) as $tech)
                  <span class="tech-pill">{{ $tech }}</span>
                @endforeach
              </div>
            @endif
          </div>
        </article>

      @empty
        <div class="empty-state">
          <div class="empty-icon">📦</div>
          <p>No projects available yet.</p>
          <small>Check back soon for exciting updates!</small>
        </div>
      @endforelse

    </div>

    <!-- Navigation Dots (Optional) -->
    <div class="slider-nav">
      <button class="nav-dot active"></button>
      <button class="nav-dot"></button>
      <button class="nav-dot"></button>
    </div>

  </div>
</section>


<!-- ================= PROJECT DETAIL MODAL ================= -->
<div class="project-modal" id="projectModal">
  <div class="modal-backdrop" onclick="closeProject()"></div>
  
  <div class="modal-content">
    <button class="modal-close" onclick="closeProject()" aria-label="Close modal">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <line x1="18" y1="6" x2="6" y2="18"></line>
        <line x1="6" y1="6" x2="18" y2="18"></line>
      </svg>
    </button>

    <div class="modal-body">
      <div class="modal-image-wrapper">
        <img id="modalImage" alt="Project preview">
      </div>
      
      <div class="modal-details">
        <h3 id="modalTitle"></h3>
        <p id="modalDesc"></p>
        
        <div class="modal-tech" id="modalTech"></div>
        
        <div class="modal-actions">
          <a id="modalDemo" href="#" target="_blank" class="btn-primary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path>
              <polyline points="15 3 21 3 21 9"></polyline>
              <line x1="10" y1="14" x2="21" y2="3"></line>
            </svg>
            Live Demo
          </a>
          <a id="modalGithub" href="#" target="_blank" class="btn-secondary">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/>
            </svg>
            Source Code
          </a>
        </div>
      </div>
    </div>
  </div>
</div>


<script>
// Modal Functions
function openProject(data) {
  const modal = document.getElementById('projectModal');
  
  document.getElementById('modalImage').src = data.image;
  document.getElementById('modalTitle').textContent = data.title;
  document.getElementById('modalDesc').textContent = data.desc;
  
  // Tech stack
  const techContainer = document.getElementById('modalTech');
  techContainer.innerHTML = '';
  if (data.tech && data.tech.length > 0) {
    data.tech.forEach(tech => {
      const pill = document.createElement('span');
      pill.className = 'tech-badge';
      pill.textContent = tech;
      techContainer.appendChild(pill);
    });
  }
  
  // Links
  document.getElementById('modalDemo').href = data.demo;
  document.getElementById('modalGithub').href = data.github;
  
  modal.classList.add('active');
  document.body.style.overflow = 'hidden';
}

function closeProject() {
  const modal = document.getElementById('projectModal');
  modal.classList.remove('active');
  document.body.style.overflow = '';
}

// Close on ESC key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') closeProject();
});
</script> --}}