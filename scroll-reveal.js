document.addEventListener('DOMContentLoaded', function () {
  const items = document.querySelectorAll('.reveal');
  if (!items.length) return;

  if (!('IntersectionObserver' in window)) {
    items.forEach(el => el.classList.add('is-visible'));
    return;
  }

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

  items.forEach(el => observer.observe(el));

  // Safety net: force-reveal anything still hidden after a few seconds,
  // in case layout quirks ever keep an element from being detected as
  // "in view" by the observer.
  setTimeout(() => {
    items.forEach(el => el.classList.add('is-visible'));
  }, 3000);

  // Slow ambient zoom on the hero image
  const heroPanel = document.querySelector('.hero-image-panel');
  if (heroPanel) {
    setTimeout(() => heroPanel.classList.add('zoomed'), 300);
  }

  // Mobile nav toggle for the new site-header
  const toggle = document.querySelector('.menu-toggle');
  const navLinks = document.querySelector('.site-nav-links');
  if (toggle && navLinks) {
    toggle.addEventListener('click', function () {
      navLinks.classList.toggle('active');
    });
  }
});
