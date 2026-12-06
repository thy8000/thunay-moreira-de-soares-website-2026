/**
 * Thunay Portfolio — menu mobile e carrossel de projetos.
 *
 * Vanilla JS, sem dependências: substitui o estado do protótipo React.
 */
(function () {
  'use strict';

  var toArray = function (list) {
    return Array.prototype.slice.call(list);
  };

  /* ---------------------------------------------------------------------
   * Menu mobile
   * ------------------------------------------------------------------- */
  var menuToggle = document.querySelector('[data-menu-toggle]');
  var mobileMenu = document.querySelector('[data-mobile-menu]');

  if (menuToggle && mobileMenu) {
    var openLabel = menuToggle.getAttribute('data-label-open') || 'Abrir menu';
    var closeLabel = menuToggle.getAttribute('data-label-close') || 'Fechar menu';

    var setMenu = function (open) {
      menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      menuToggle.setAttribute('aria-label', open ? closeLabel : openLabel);

      if (open) {
        mobileMenu.removeAttribute('hidden');
      } else {
        mobileMenu.setAttribute('hidden', '');
      }
    };

    menuToggle.addEventListener('click', function () {
      setMenu(mobileMenu.hasAttribute('hidden'));
    });

    toArray(mobileMenu.querySelectorAll('a')).forEach(function (link) {
      link.addEventListener('click', function () {
        setMenu(false);
      });
    });

    document.addEventListener('keydown', function (event) {
      if (event.key === 'Escape' && !mobileMenu.hasAttribute('hidden')) {
        setMenu(false);
        menuToggle.focus();
      }
    });
  }

  /* ---------------------------------------------------------------------
   * Carrossel de projetos
   * ------------------------------------------------------------------- */
  toArray(document.querySelectorAll('[data-carousel]')).forEach(function (carousel) {
    var slides = toArray(carousel.querySelectorAll('[data-slide]'));

    if (slides.length < 2) {
      return;
    }

    var dots = toArray(carousel.querySelectorAll('[data-goto]'));
    var currentEl = carousel.querySelector('[data-counter-current]');
    var totalEl = carousel.querySelector('[data-counter-total]');
    var prevButton = carousel.querySelector('[data-prev]');
    var nextButton = carousel.querySelector('[data-next]');
    var index = slides.findIndex(function (slide) {
      return !slide.hasAttribute('hidden');
    });

    if (index < 0) {
      index = 0;
    }

    var pad = function (number) {
      return String(number).padStart(2, '0');
    };

    var updateMeta = function () {
      if (currentEl) {
        currentEl.textContent = pad(index + 1);
      }

      if (totalEl) {
        totalEl.textContent = pad(slides.length);
      }

      dots.forEach(function (dot, dotIndex) {
        var isActive = dotIndex === index;

        dot.classList.toggle('is-active', isActive);

        if (isActive) {
          dot.setAttribute('aria-current', 'true');
        } else {
          dot.removeAttribute('aria-current');
        }
      });
    };

    var show = function (target, direction) {
      target = (target + slides.length) % slides.length;

      if (target === index) {
        return;
      }

      var current = slides[index];
      var incoming = slides[target];

      current.setAttribute('hidden', '');
      current.classList.remove('is-active');

      incoming.removeAttribute('hidden');
      incoming.classList.remove('project-slide--next', 'project-slide--prev');

      // Força o reflow para reiniciar a animação de entrada.
      void incoming.offsetWidth;

      incoming.classList.add('project-slide--' + direction, 'is-active');

      index = target;
      updateMeta();
    };

    dots.forEach(function (dot, dotIndex) {
      dot.addEventListener('click', function () {
        show(dotIndex, dotIndex > index ? 'next' : 'prev');
      });
    });

    if (prevButton) {
      prevButton.addEventListener('click', function () {
        show(index - 1, 'prev');
      });
    }

    if (nextButton) {
      nextButton.addEventListener('click', function () {
        show(index + 1, 'next');
      });
    }

    carousel.addEventListener('keydown', function (event) {
      if (event.key === 'ArrowLeft') {
        event.preventDefault();
        show(index - 1, 'prev');
      }

      if (event.key === 'ArrowRight') {
        event.preventDefault();
        show(index + 1, 'next');
      }
    });

    updateMeta();
  });
})();
