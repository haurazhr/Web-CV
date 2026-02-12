const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-menu a");

/* ================= NAV ACTIVE ================= */
window.addEventListener("scroll", () => {
  let current = "";

  sections.forEach(section => {
    const sectionTop = section.offsetTop - 150;
    if (pageYOffset >= sectionTop) {
      current = section.getAttribute("id");
    }
  });

  navLinks.forEach(a => {
    a.classList.remove("active");
    if (a.getAttribute("href") === "#" + current) {
      a.classList.add("active");
    }
  });
});

/* ================= PROJECT MODAL ================= */
document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("projectModal");

  document.querySelectorAll(".project-card").forEach(card => {
    card.addEventListener("click", () => {

      modal.classList.add("active");

      document.getElementById("modalImage").src = card.dataset.image;
      document.getElementById("modalTitle").innerText = card.dataset.title;
      document.getElementById("modalDesc").innerText = card.dataset.desc;

      const techBox = document.getElementById("modalTech");
      techBox.innerHTML = "";

      const techs = JSON.parse(card.dataset.tech || "[]");
      techs.forEach(t => {
        const span = document.createElement("span");
        span.innerText = t;
        techBox.appendChild(span);
      });

      document.getElementById("modalGithub").href = card.dataset.github || "#";
      document.body.style.overflow = "hidden";
    });
  });
});

/* ================= CLOSE MODAL ================= */
function closeProject() {
  document.getElementById("projectModal").classList.remove("active");
  document.body.style.overflow = "";
}


