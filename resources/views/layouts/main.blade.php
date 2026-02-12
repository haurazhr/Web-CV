<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Haura Portfolio</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

</head>
<body>

  {{-- NAVBAR --}}
  @include('components.navbar')

  {{-- PAGE CONTENT --}}
  @yield('content')



<script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@3/dist/email.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const form = document.getElementById("contact-form");
  if (!form) return; 

  emailjs.init("qdhOsAbSOZnav5o_L");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    emailjs.sendForm(
      "service_lak3gpk",
      "template_ztmkdg6",
      form
    ).then(function () {

      
      fetch("/contact", {
        method: "POST",
        headers: {
          "X-CSRF-TOKEN": document.querySelector("input[name=_token]").value,
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          name: form.name.value,
          email: form.email.value,
          subject: form.subject.value,
          message: form.message.value
        })
      });

      alert("Message sent!");
      form.reset();

    }).catch(function (error) {
      alert("Failed to send message");
      console.error(error);
    });
  });

});
</script>




<script src="{{ asset('assets/js/main.js') }}"></script>

</body>



</html>
