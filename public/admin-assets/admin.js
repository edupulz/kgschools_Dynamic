(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {
    if (window.lucide && typeof window.lucide.createIcons === 'function') {
      window.lucide.createIcons();
    }

    var sidebar = document.getElementById('adminSidebar');
    var backdrop = document.getElementById('adminBackdrop');
    var menuBtn = document.getElementById('adminMenuBtn');

    function setSidebar(open) {
      if (!sidebar || !backdrop) return;
      sidebar.classList.toggle('is-open', open);
      backdrop.classList.toggle('is-open', open);
    }

    if (menuBtn) {
      menuBtn.addEventListener('click', function () {
        setSidebar(!sidebar.classList.contains('is-open'));
      });
    }

    if (backdrop) {
      backdrop.addEventListener('click', function () {
        setSidebar(false);
      });
    }

    var userTrigger = document.getElementById('adminUserTrigger');
    var userDropdown = document.getElementById('adminUserDropdown');

    if (userTrigger && userDropdown) {
      userTrigger.addEventListener('click', function (e) {
        e.stopPropagation();
        var open = userDropdown.classList.toggle('is-open');
        userTrigger.setAttribute('aria-expanded', open ? 'true' : 'false');
      });

      document.addEventListener('click', function (e) {
        if (!userDropdown.contains(e.target) && !userTrigger.contains(e.target)) {
          userDropdown.classList.remove('is-open');
          userTrigger.setAttribute('aria-expanded', 'false');
        }
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        setSidebar(false);
        if (userDropdown) {
          userDropdown.classList.remove('is-open');
        }
      }
    });

    document.querySelectorAll('[data-admin-repeater]').forEach(function (group) {
      var list = group.querySelector('[data-repeater-list]');
      var addBtn = group.querySelector('[data-repeater-add]');
      if (!list || !addBtn) return;

      function bindRemove(btn) {
        btn.addEventListener('click', function () {
          if (list.children.length > 1) {
            btn.closest('[data-repeater-item]').remove();
          } else {
            btn.closest('[data-repeater-item]').querySelectorAll('input, textarea').forEach(function (el) {
              el.value = '';
            });
          }
        });
      }

      list.querySelectorAll('[data-repeater-remove]').forEach(bindRemove);

      addBtn.addEventListener('click', function () {
        var first = list.children[0];
        if (!first) return;
        var clone = first.cloneNode(true);
        clone.querySelectorAll('input, textarea, select').forEach(function (el) {
          el.value = '';
        });
        clone.querySelectorAll('[data-repeater-remove]').forEach(bindRemove);
        list.appendChild(clone);
      });
    });
  });

  // Reusable Media Library Picker Modal
  var activePicker = null;
  var modalEl = null;
  var cacheByType = {};

  function ensureModal() {
    if (modalEl) return modalEl;
    modalEl = document.createElement('div');
    modalEl.id = 'mediaPickerModal';
    modalEl.style.cssText = 'position:fixed;inset:0;z-index:2000;background:rgba(3,2,19,0.45);display:none;align-items:center;justify-content:center;padding:20px;';
    modalEl.innerHTML =
      '<div style="background:#fff;border:1px solid #E5E5E5;border-radius:14px;width:100%;max-width:780px;max-height:85vh;display:flex;flex-direction:column;overflow:hidden;">' +
        '<div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1px solid #E5E5E5;">' +
          '<strong style="font-size:15px;">Select from Media Library</strong>' +
          '<button type="button" data-mp-close class="btn-admin btn-admin--secondary btn-admin--sm">Close</button>' +
        '</div>' +
        '<div style="padding:12px 20px;border-bottom:1px solid #E5E5E5;background:#FAFAFA;">' +
          '<input type="text" data-mp-search class="field__input" style="width:100%;max-width:none;" placeholder="Search by filename or alt text...">' +
        '</div>' +
        '<div data-mp-grid style="padding:16px 20px;overflow-y:auto;display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:12px;"></div>' +
      '</div>';
    document.body.appendChild(modalEl);

    modalEl.querySelector('[data-mp-close]').addEventListener('click', function () {
      modalEl.style.display = 'none';
      activePicker = null;
    });
    modalEl.addEventListener('click', function (e) {
      if (e.target === modalEl) {
        modalEl.style.display = 'none';
        activePicker = null;
      }
    });
    modalEl.querySelector('[data-mp-search]').addEventListener('input', function () {
      renderGrid(activePicker ? (activePicker.getAttribute('data-picker-type') || 'images') : 'images', this.value);
    });
    return modalEl;
  }

  function renderGrid(type, query) {
    var grid = modalEl.querySelector('[data-mp-grid]');
    var items = cacheByType[type] || [];
    var q = (query || '').trim().toLowerCase();
    var filtered = q ? items.filter(function (it) {
      return (it.original_name || '').toLowerCase().indexOf(q) !== -1 ||
             (it.filename || '').toLowerCase().indexOf(q) !== -1 ||
             (it.alt_text || '').toLowerCase().indexOf(q) !== -1;
    }) : items;

    grid.innerHTML = '';
    if (!filtered.length) {
      grid.innerHTML = '<div style="grid-column:1/-1;color:#717182;font-size:13px;padding:24px;text-align:center;">No matching media items found.</div>';
      return;
    }

    filtered.forEach(function (it) {
      var btn = document.createElement('button');
      btn.type = 'button';
      btn.style.cssText = 'border:1px solid #E5E5E5;border-radius:10px;padding:8px;background:#fff;text-align:left;cursor:pointer;display:flex;flex-direction:column;gap:6px;';
      var thumb = it.mime_type && it.mime_type.indexOf('image/') === 0
        ? '<img src="' + it.url + '" alt="" style="width:100%;height:92px;object-fit:cover;border-radius:6px;background:#F3F3F5;">'
        : '<div style="width:100%;height:92px;border-radius:6px;background:#F3F3F5;display:flex;align-items:center;justify-content:center;font-weight:600;font-size:12px;">PDF</div>';
      btn.innerHTML = thumb +
        '<div style="font-size:12px;font-weight:500;color:#030213;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + (it.original_name || it.filename) + '</div>' +
        '<div style="font-size:11px;color:#717182;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + (it.alt_text || '') + '</div>';
      btn.addEventListener('click', function () {
        if (!activePicker) return;
        var mode = activePicker.getAttribute('data-picker-mode') || 'id';
        var input = activePicker.querySelector('[data-media-picker-input]');
        var preview = activePicker.querySelector('[data-media-picker-preview]');
        if (input) input.value = mode === 'path' ? it.file_path : String(it.id);
        if (preview) {
          var imgHtml = it.mime_type && it.mime_type.indexOf('image/') === 0
            ? '<img src="' + it.url + '" alt="" style="width:44px;height:34px;object-fit:cover;border-radius:6px;border:1px solid #E5E5E5;">'
            : '<span class="badge-pill badge-pill--dark">PDF</span>';
          preview.innerHTML = imgHtml + '<span style="font-size:12.5px;font-weight:500;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">' + (it.original_name || it.filename) + '</span>';
        }
        modalEl.style.display = 'none';
        activePicker = null;
      });
      grid.appendChild(btn);
    });
  }

  document.addEventListener('click', function (e) {
    var openBtn = e.target.closest('[data-media-picker-open]');
    if (openBtn) {
      activePicker = openBtn.closest('[data-media-picker]');
      if (!activePicker) return;
      var type = activePicker.getAttribute('data-picker-type') || 'images';
      var m = ensureModal();
      var searchInput = m.querySelector('[data-mp-search]');
      searchInput.value = '';
      m.style.display = 'flex';
      if (cacheByType[type]) {
        renderGrid(type, '');
      } else {
        m.querySelector('[data-mp-grid]').innerHTML = '<div style="grid-column:1/-1;color:#717182;font-size:13px;padding:24px;text-align:center;">Loading library...</div>';
        fetch('/admin/media/picker.json?type=' + encodeURIComponent(type), { credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            cacheByType[type] = data.items || [];
            renderGrid(type, searchInput.value);
          });
      }
      return;
    }

    var clearBtn = e.target.closest('[data-media-picker-clear]');
    if (clearBtn) {
      var picker = clearBtn.closest('[data-media-picker]');
      if (!picker) return;
      var input = picker.querySelector('[data-media-picker-input]');
      var preview = picker.querySelector('[data-media-picker-preview]');
      if (input) input.value = '';
      if (preview) preview.innerHTML = '<span style="font-size:12.5px;color:#717182;">— None selected —</span>';
    }
  });
})();
