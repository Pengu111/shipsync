import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {
  const burger = document.getElementById("burger");
  const mobileMenu = document.getElementById("mobileMenu");
  const year = document.getElementById("year");

  if (year) year.textContent = String(new Date().getFullYear());

  if (burger && mobileMenu) {
    burger.addEventListener("click", () => {
      const opened = burger.getAttribute("aria-expanded") === "true";
      burger.setAttribute("aria-expanded", String(!opened));
      mobileMenu.classList.toggle("hidden");
    });

    mobileMenu.querySelectorAll("a").forEach((a) => {
      a.addEventListener("click", () => {
        mobileMenu.classList.add("hidden");
        burger.setAttribute("aria-expanded", "false");
      });
    });
  }

  const fakeSubmit = document.getElementById("fakeSubmit");
  const formHint = document.getElementById("formHint");
  if (fakeSubmit && formHint) {
    fakeSubmit.addEventListener("click", () => {
      formHint.textContent = "Terkirim (demo). Nanti sambungkan ke email/WA.";
    });
  }

  const revealObserver = new IntersectionObserver(
  (entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add("show");
      }
    });
  },
  {
    threshold: 0.15,
  }
);

document.querySelectorAll(".reveal, .reveal-left, .reveal-right")
  .forEach((el) => revealObserver.observe(el));

document.querySelectorAll('a[href^="#"]').forEach(anchor => {
  anchor.addEventListener('click', function (e) {
    e.preventDefault();
    const target = document.querySelector(this.getAttribute('href'));
    if (!target) return;

    target.scrollIntoView({
      behavior: 'smooth',
      block: 'start'
    });
  });
});

});


