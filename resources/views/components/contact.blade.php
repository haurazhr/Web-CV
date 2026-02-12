<section class="contact" id="contact">
  <div class="contact-container">


    <div class="contact-info">
      <h2>Let’s Get In Touch<span>.</span></h2>
      <p class="subtitle">
        Feel free to reach out for collaboration, projects, or opportunities.
      </p>

      <ul class="contact-list">
        @foreach($contacts as $contact)
          <li>

            <div class="icon">
              <img src="{{ asset('assets/icons/'.$contact->icon) }}" alt="">
            </div>

            <div>
              <a href="{{ $contact->value }}" target="_blank">
                <strong>{{ $contact->label }}</strong>
              </a>

              @if($contact->extra)
                <br>
                <span>{{ $contact->extra }}</span>
              @endif
            </div>

          </li>
        @endforeach
      </ul>
    </div>



    <form id="contact-form" class="contact-form">
  @csrf

  <div class="form-grid">
    <input type="text" name="name" placeholder="Name" required>
    <input type="email" name="email" placeholder="Email" required>
    <input type="text" name="subject" placeholder="Subject">
    <textarea name="message" placeholder="Message" required></textarea>
  </div>

  <button type="submit" class="btn-submit">
    Submit
  </button>
</form>


  </div>
</section>
