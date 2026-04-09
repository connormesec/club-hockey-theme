(function () {
  var toggle = document.querySelector('.ch-menu-toggle');
  var header = document.querySelector('.ch-header');
  var nav    = document.querySelector('.ch-nav');

  if (!toggle || !header || !nav) return;

  var navList = nav.querySelector('.ch-nav-list');
  if (!navList) return;

  // Sliding ink underline on desktop
  var ink = document.getElementById('ch-nav-ink');
  if (ink) {
    var topLinks = navList.querySelectorAll(':scope > li > a');
    topLinks.forEach(function (el) {
      el.addEventListener('mouseenter', function () {
        var nr = nav.getBoundingClientRect();
        var er = el.getBoundingClientRect();
        ink.style.left    = (er.left - nr.left) + 'px';
        ink.style.width   = er.width + 'px';
        ink.style.opacity = '1';
      });
    });
    nav.addEventListener('mouseleave', function () {
      ink.style.opacity = '0';
    });
  }

  // Mobile menu toggle
  toggle.addEventListener('click', function () {
    var expanded = toggle.getAttribute('aria-expanded') === 'true';
    toggle.setAttribute('aria-expanded', String(!expanded));
    navList.classList.toggle('ch-nav-open');
  });

  // Close menu when clicking a link
  navList.addEventListener('click', function (e) {
    if (e.target.tagName === 'A') {
      toggle.setAttribute('aria-expanded', 'false');
      navList.classList.remove('ch-nav-open');
    }
  });

  // Reset on resize to desktop
  window.addEventListener('resize', function () {
    if (window.innerWidth > 820) {
      toggle.setAttribute('aria-expanded', 'false');
      navList.classList.remove('ch-nav-open');
    }
  });
})();
