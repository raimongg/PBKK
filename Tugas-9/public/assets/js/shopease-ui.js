/**
 * ShopEase UI Interactions (antislop DURING mode)
 * - Working Light / Dark theme toggle persisted in localStorage (R-21, R-34)
 * - Purposeful section scroll reveal via IntersectionObserver (R-19, MOTION 2)
 * - Password strength indicator & form submit busy feedback (R-27)
 * - Respects prefers-reduced-motion (R-39)
 */
(function () {
  'use strict';

  var STORAGE_KEY = 'shopease-theme';

  // 1. Light / Dark Theme Toggle (R-21 & R-34)
  function applyTheme(theme) {
    var resolved = theme === 'dark' ? 'dark' : 'light';
    document.documentElement.setAttribute('data-theme', resolved);
    document.documentElement.setAttribute('data-bs-theme', resolved);

    document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
      var isDark = resolved === 'dark';
      btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
      btn.setAttribute('aria-label', isDark ? 'Ganti ke tema terang' : 'Ganti ke tema gelap');
      btn.setAttribute('title', isDark ? 'Tema Terang' : 'Tema Gelap');

      var icon = btn.querySelector('[data-theme-icon]');
      if (icon) {
        icon.className = isDark ? 'ti ti-sun' : 'ti ti-moon';
      }
      var text = btn.querySelector('[data-theme-text]');
      if (text) {
        text.textContent = isDark ? 'Terang' : 'Gelap';
      }
    });
  }

  var initialTheme = document.documentElement.getAttribute('data-theme') || 'light';
  applyTheme(initialTheme);

  document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var current = document.documentElement.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
      var next = current === 'dark' ? 'light' : 'dark';
      try {
        localStorage.setItem(STORAGE_KEY, next);
      } catch (e) {}
      applyTheme(next);
    });
  });

  // 2. Purposeful scroll reveal on major sections (MOTION 2, respects reduced motion)
  var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  var revealNodes = document.querySelectorAll('.se-reveal');

  if (revealNodes.length > 0 && !prefersReduced && 'IntersectionObserver' in window) {
    document.documentElement.classList.add('se-js-ready');
    var io = new IntersectionObserver(
      function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.1 }
    );
    revealNodes.forEach(function (el) {
      io.observe(el);
    });
  } else {
    revealNodes.forEach(function (el) {
      el.classList.add('is-visible');
    });
  }

  // 3. Password strength indicator on /register
  var pwInput = document.querySelector('[data-pw-strength]');
  if (pwInput) {
    var bar = document.getElementById('sePwBar');
    var label = document.getElementById('sePwLabel');
    pwInput.addEventListener('input', function () {
      var val = pwInput.value || '';
      var score = 0;
      if (val.length >= 6) score++;
      if (val.length >= 8) score++;
      if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
      if (val.length >= 12 || /[^A-Za-z0-9]/.test(val)) score++;

      var scales = [0, 0.25, 0.5, 0.75, 1];
      var colors = ['transparent', '#AD2017', '#B4690E', '#B84A27', '#1B6543'];
      var texts = ['', 'Lemah', 'Cukup', 'Baik', 'Kuat'];

      if (bar) {
        bar.style.transform = 'scaleX(' + scales[score] + ')';
        bar.style.backgroundColor = colors[score];
      }
      if (label) {
        label.textContent = val.length > 0 ? 'Kekuatan password: ' + texts[score] : 'Minimal 8 karakter.';
      }
    });
  }

  // 4. Form submit loading state (R-27)
  document.querySelectorAll('form[data-se-loading]').forEach(function (form) {
    form.addEventListener('submit', function () {
      var btn = form.querySelector('button[type="submit"]');
      if (btn && !btn.disabled) {
        btn.setAttribute('aria-busy', 'true');
        btn.disabled = true;
        var loadingText = btn.getAttribute('data-loading-text') || 'Memproses...';
        btn.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span>' + loadingText + '</span>';
      }
    });
  });
})();
