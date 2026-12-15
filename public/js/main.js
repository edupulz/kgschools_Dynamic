/* ==========================================================================
   KG Matric Hr. Sec. School (KG SCHOOLS) – Shared JavaScript
   ========================================================================== */

(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    initStickyHeader();
    initMobileMenu();
    initNavDropdown();
    initActiveNav();
    initRevealObserver();
    initScrollToTop();
    initGalleryLightbox();
    initInteractiveCards();
    initForms();
  });

  /* ------------------------------------------------------------------------
     Sticky Header Shadow on Scroll
     ------------------------------------------------------------------------ */
  function initStickyHeader() {
    var header = document.querySelector('.site-header');
    if (!header) return;

    function onScroll() {
      if (window.scrollY > 12) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    }

    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* ------------------------------------------------------------------------
     Accessible Mobile Hamburger Menu (< 900px)
     ------------------------------------------------------------------------ */
  function initMobileMenu() {
    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (!toggle || !nav) return;

    var hamburgerSvg =
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">' +
      '<line x1="3" y1="6" x2="21" y2="6"></line>' +
      '<line x1="3" y1="12" x2="21" y2="12"></line>' +
      '<line x1="3" y1="18" x2="21" y2="18"></line>' +
      '</svg>';

    var closeSvg =
      '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true">' +
      '<line x1="18" y1="6" x2="6" y2="18"></line>' +
      '<line x1="6" y1="6" x2="18" y2="18"></line>' +
      '</svg>';

    function setMenuState(isOpen) {
      nav.classList.toggle('is-open', isOpen);
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
      toggle.setAttribute('aria-label', isOpen ? 'Close navigation menu' : 'Toggle navigation menu');
      toggle.innerHTML = isOpen ? closeSvg : hamburgerSvg;
    }

    function closeMenu() {
      setMenuState(false);
    }

    toggle.addEventListener('click', function (e) {
      e.stopPropagation();
      var isOpen = !nav.classList.contains('is-open');
      setMenuState(isOpen);
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && nav.classList.contains('is-open')) {
        closeMenu();
        toggle.focus();
      }
    });

    document.addEventListener('click', function (e) {
      if (
        nav.classList.contains('is-open') &&
        !nav.contains(e.target) &&
        !toggle.contains(e.target)
      ) {
        closeMenu();
      }
    });
  }

  /* ------------------------------------------------------------------------
     Navigation Dropdown Menus (Academics & Facilities)
     ------------------------------------------------------------------------ */
  function initNavDropdown() {
    var dropdowns = document.querySelectorAll('.nav-dropdown');
    if (!dropdowns.length) return;

    function closeAll(except) {
      dropdowns.forEach(function (dd) {
        if (dd !== except) {
          dd.classList.remove('is-open');
          var t = dd.querySelector('.nav-dropdown__toggle');
          if (t) t.setAttribute('aria-expanded', 'false');
        }
      });
    }

    dropdowns.forEach(function (dropdown) {
      var btn = dropdown.querySelector('.nav-dropdown__toggle');
      if (!btn) return;

      function setOpen(open) {
        if (open) closeAll(dropdown);
        dropdown.classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', open ? 'true' : 'false');
      }

      btn.addEventListener('click', function (e) {
        if (btn.tagName === 'A') {
          if (window.innerWidth <= 900 && !dropdown.classList.contains('is-open')) {
            e.preventDefault();
            e.stopPropagation();
            setOpen(true);
          }
          return;
        }
        e.stopPropagation();
        setOpen(!dropdown.classList.contains('is-open'));
      });
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        dropdowns.forEach(function (dd) {
          if (dd.classList.contains('is-open')) {
            dd.classList.remove('is-open');
            var t = dd.querySelector('.nav-dropdown__toggle');
            if (t) {
              t.setAttribute('aria-expanded', 'false');
              t.focus();
            }
          }
        });
      }
    });

    document.addEventListener('click', function (e) {
      dropdowns.forEach(function (dd) {
        if (dd.classList.contains('is-open') && !dd.contains(e.target)) {
          dd.classList.remove('is-open');
          var t = dd.querySelector('.nav-dropdown__toggle');
          if (t) t.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  /* ------------------------------------------------------------------------
     Active Navigation Link Based on Current Page
     ------------------------------------------------------------------------ */
  function initActiveNav() {
    function normalizePath(p) {
      return (p || '/').replace(/\/index\.html$/i, '/');
    }

    var currentPath = normalizePath(window.location.pathname);
    var links = document.querySelectorAll('.main-nav a[href]');

    links.forEach(function (link) {
      var linkPath = normalizePath(link.pathname);
      if (linkPath === currentPath) {
        link.classList.add('is-active');
        link.setAttribute('aria-current', 'page');
        var parentDropdown = link.closest('.nav-dropdown');
        if (parentDropdown) {
          var toggle = parentDropdown.querySelector('.nav-dropdown__toggle');
          if (toggle) toggle.classList.add('is-active');
        }
      }
    });
  }

  /* ------------------------------------------------------------------------
     Fade-Up on Scroll (IntersectionObserver, respects prefers-reduced-motion)
     ------------------------------------------------------------------------ */
  function initRevealObserver() {
    var items = document.querySelectorAll('.reveal');
    if (!items.length) return;

    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reducedMotion || !('IntersectionObserver' in window)) {
      items.forEach(function (el) {
        el.classList.add('is-visible');
      });
      return;
    }

    var observer = new IntersectionObserver(
      function (entries, obs) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: '0px 0px -30px 0px' }
    );

    items.forEach(function (el) {
      observer.observe(el);
    });
  }

  /* ------------------------------------------------------------------------
     Interactive Slide-Up Cards (Academics Subpages: Click & Keyboard Support)
     ------------------------------------------------------------------------ */
  function initInteractiveCards() {
    var cards = document.querySelectorAll('.approach-card, .skill-card, .day-step, .facility-card:not(a)');
    if (!cards.length) return;

    cards.forEach(function (card) {
      if (!card.hasAttribute('tabindex')) {
        card.setAttribute('tabindex', '0');
      }
      card.setAttribute('role', 'button');
      card.setAttribute('aria-expanded', 'false');

      function toggleCard() {
        var isExpanded = card.classList.toggle('is-expanded');
        card.setAttribute('aria-expanded', isExpanded ? 'true' : 'false');
      }

      card.addEventListener('click', function () {
        toggleCard();
      });

      card.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          toggleCard();
        }
      });
    });

    document.addEventListener('click', function (e) {
      cards.forEach(function (card) {
        if (card.classList.contains('is-expanded') && !card.contains(e.target)) {
          card.classList.remove('is-expanded');
          card.setAttribute('aria-expanded', 'false');
        }
      });
    });
  }

  /* ------------------------------------------------------------------------
     Scroll to Top Button
     ------------------------------------------------------------------------ */
  function initScrollToTop() {
    var btn = document.getElementById('scrollTopBtn');
    if (!btn) return;

    function toggleBtn() {
      if (window.scrollY > 360) {
        btn.classList.add('is-visible');
      } else {
        btn.classList.remove('is-visible');
      }
    }

    toggleBtn();
    window.addEventListener('scroll', toggleBtn, { passive: true });

    btn.addEventListener('click', function () {
      window.scrollTo({ top: 0, behavior: 'smooth' });
    });
  }

  /* ------------------------------------------------------------------------
     Gallery Lightbox with Keyboard Navigation
     ------------------------------------------------------------------------ */
  function initGalleryLightbox() {
    var triggers = Array.prototype.slice.call(
      document.querySelectorAll('[data-lightbox-src]')
    );
    var lightbox = document.getElementById('galleryLightbox');
    if (!triggers.length || !lightbox) return;

    var imgEl = lightbox.querySelector('.lightbox__img');
    var captionEl = lightbox.querySelector('.lightbox__caption');
    var closeBtn = lightbox.querySelector('.lightbox__close');
    var prevBtn = lightbox.querySelector('.lightbox__prev');
    var nextBtn = lightbox.querySelector('.lightbox__next');
    var activeIndex = 0;
    var lastFocused = null;

    function showImage(index) {
      if (index < 0) index = triggers.length - 1;
      if (index >= triggers.length) index = 0;
      activeIndex = index;

      var item = triggers[activeIndex];
      var src = item.getAttribute('data-lightbox-src');
      var alt = item.getAttribute('data-lightbox-alt') || '';
      imgEl.src = src;
      imgEl.alt = alt;
      captionEl.textContent = alt;
    }

    function openLightbox(index) {
      lastFocused = document.activeElement;
      showImage(index);
      lightbox.classList.add('is-open');
      lightbox.setAttribute('aria-hidden', 'false');
      document.body.style.overflow = 'hidden';
      if (closeBtn) closeBtn.focus();
    }

    function closeLightbox() {
      lightbox.classList.remove('is-open');
      lightbox.setAttribute('aria-hidden', 'true');
      document.body.style.overflow = '';
      if (lastFocused && typeof lastFocused.focus === 'function') {
        lastFocused.focus();
      }
    }

    triggers.forEach(function (trigger, idx) {
      trigger.addEventListener('click', function () {
        openLightbox(idx);
      });
    });

    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);
    if (prevBtn) {
      prevBtn.addEventListener('click', function () {
        showImage(activeIndex - 1);
      });
    }
    if (nextBtn) {
      nextBtn.addEventListener('click', function () {
        showImage(activeIndex + 1);
      });
    }

    lightbox.addEventListener('click', function (e) {
      if (e.target === lightbox) {
        closeLightbox();
      }
    });

    document.addEventListener('keydown', function (e) {
      if (!lightbox.classList.contains('is-open')) return;
      if (e.key === 'Escape') {
        closeLightbox();
      } else if (e.key === 'ArrowLeft') {
        showImage(activeIndex - 1);
      } else if (e.key === 'ArrowRight') {
        showImage(activeIndex + 1);
      }
    });
  }

  /* ------------------------------------------------------------------------
     Accessible Form Validation (Admission & Join the Team)
     ------------------------------------------------------------------------ */
  function initForms() {
    initRepeaters();

    var forms = document.querySelectorAll('form[data-validate]');
    if (!forms.length) return;

    forms.forEach(function (form) {
      var statusEl = form.querySelector('.form-status');

      form.addEventListener('blur', function (e) {
        if (e.target.matches('input, select, textarea')) {
          validateField(e.target);
        }
      }, true);

      form.addEventListener('input', function (e) {
        if (e.target.matches('input, select, textarea') && e.target.classList.contains('is-invalid')) {
          validateField(e.target);
        }
      });

      form.addEventListener('change', function (e) {
        if (e.target.matches('input[type="checkbox"], select') && e.target.classList.contains('is-invalid')) {
          validateField(e.target);
        }
      });

      form.addEventListener('submit', function (e) {
        e.preventDefault();
        var fields = form.querySelectorAll('input:not([type="hidden"]):not([name="website_url"]), select, textarea');
        var allValid = true;
        var firstInvalid = null;

        fields.forEach(function (field) {
          if (!validateField(field)) {
            allValid = false;
            if (!firstInvalid) firstInvalid = field;
          }
        });

        if (!allValid) {
          if (statusEl) {
            statusEl.className = 'form-status is-error';
            statusEl.textContent = 'Please correct the highlighted fields before submitting.';
          }
          if (firstInvalid) firstInvalid.focus();
          return;
        }

        var action = form.getAttribute('action');
        if (!action) {
          if (statusEl) {
            statusEl.className = 'form-status is-success';
            statusEl.textContent =
              form.getAttribute('data-success-msg') ||
              'Thank you! Your submission has been received. Our school office will contact you shortly.';
          }
          form.reset();
          fields.forEach(function (field) {
            field.classList.remove('is-invalid');
            field.removeAttribute('aria-invalid');
            var err = document.getElementById(field.id + 'Error');
            if (err) err.textContent = '';
          });
          return;
        }

        var submitBtn = form.querySelector('button[type="submit"]');
        if (submitBtn) submitBtn.disabled = true;
        if (statusEl) {
          statusEl.className = 'form-status';
          statusEl.textContent = 'Submitting...';
        }

        fetch(action, {
          method: 'POST',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          },
          body: new FormData(form),
          credentials: 'same-origin'
        })
          .then(function (res) {
            return res.json().catch(function () {
              return { ok: false, message: 'Unable to submit form right now. Please try again.' };
            });
          })
          .then(function (data) {
            if (data && data.ok) {
              if (statusEl) {
                statusEl.className = 'form-status is-success';
                statusEl.textContent =
                  data.message ||
                  form.getAttribute('data-success-msg') ||
                  'Thank you! Your submission has been received. Our school office will contact you shortly.';
              }
              form.reset();
              fields.forEach(function (field) {
                field.classList.remove('is-invalid');
                field.removeAttribute('aria-invalid');
                var err = document.getElementById(field.id + 'Error');
                if (err) err.textContent = '';
              });
            } else {
              if (statusEl) {
                statusEl.className = 'form-status is-error';
                statusEl.textContent = (data && data.message) || 'Please correct the highlighted fields before submitting.';
              }
              if (data && data.errors) {
                Object.keys(data.errors).forEach(function (name) {
                  var f = form.querySelector('[name="' + name + '"]');
                  if (f) {
                    f.classList.add('is-invalid');
                    f.setAttribute('aria-invalid', 'true');
                    var err = document.getElementById(f.id + 'Error');
                    if (err) err.textContent = data.errors[name];
                  }
                });
              }
            }
          })
          .catch(function () {
            if (statusEl) {
              statusEl.className = 'form-status is-error';
              statusEl.textContent = 'Network error while submitting. Please try again.';
            }
          })
          .finally(function () {
            if (submitBtn) submitBtn.disabled = false;
          });
      });
    });
  }

  function initRepeaters() {
    var groups = document.querySelectorAll('[data-repeater]');
    groups.forEach(function (group) {
      var list = group.querySelector('[data-repeater-list]');
      var addBtn = group.querySelector('[data-repeater-add]');
      var removeBtn = group.querySelector('[data-repeater-remove]');
      if (!list || !addBtn || !removeBtn) return;

      var counter = list.children.length;

      function updateRemoveState() {
        removeBtn.disabled = list.children.length <= 1;
      }

      addBtn.addEventListener('click', function () {
        var template = list.children[0];
        if (!template) return;
        counter += 1;
        var clone = template.cloneNode(true);

        clone.querySelectorAll('input, textarea, select').forEach(function (el) {
          var oldId = el.id;
          var newId = oldId + '_' + counter;
          el.id = newId;
          el.value = '';
          el.classList.remove('is-invalid');
          el.removeAttribute('aria-invalid');
          var lbl = clone.querySelector('label[for="' + oldId + '"]');
          if (lbl) lbl.setAttribute('for', newId);
        });

        list.appendChild(clone);
        updateRemoveState();
      });

      removeBtn.addEventListener('click', function () {
        if (list.children.length > 1) {
          list.removeChild(list.lastElementChild);
          updateRemoveState();
        }
      });

      updateRemoveState();
    });
  }

  function validateField(field) {
    if (field.type === 'button' || field.type === 'submit' || field.type === 'hidden') {
      return true;
    }

    var errEl = document.getElementById(field.id + 'Error');
    var value = (field.value || '').trim();
    var msg = '';

    if (field.type === 'checkbox') {
      if (field.hasAttribute('required') && !field.checked) {
        msg = 'Please confirm this declaration before submitting.';
      }
    } else if (field.hasAttribute('required') && !value) {
      msg = 'This field is required.';
    } else if (value && field.type === 'email') {
      var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(value)) {
        msg = 'Please enter a valid email address.';
      }
    } else if (value && field.type === 'tel') {
      var digits = value.replace(/\D/g, '');
      if (digits.length < 10 || digits.length > 13) {
        msg = 'Please enter a valid 10-digit phone number.';
      }
    }

    if (msg) {
      field.classList.add('is-invalid');
      field.setAttribute('aria-invalid', 'true');
      if (errEl) errEl.textContent = msg;
      return false;
    }

    field.classList.remove('is-invalid');
    field.removeAttribute('aria-invalid');
    if (errEl) errEl.textContent = '';
    return true;
  }
})();
