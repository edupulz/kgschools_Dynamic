/* ==========================================================================
   KG Matric Hr. Sec. School (KG SCHOOLS) – Auto-Sliding Announcements Bar
   Update the ANNOUNCEMENTS array below to add, edit, or remove items.
   ========================================================================== */

(function () {
  'use strict';

  var ANNOUNCEMENTS = Array.isArray(window.KG_ANNOUNCEMENTS) ? window.KG_ANNOUNCEMENTS : [];

  var SCROLL_SPEED_PX_PER_SEC = 60;

  document.addEventListener('DOMContentLoaded', function () {
    var bar = document.getElementById('announcementBar');
    if (!bar || !ANNOUNCEMENTS.length) return;

    var track = bar.querySelector('.announcement-bar__track');

    function buildGroup(isClone) {
      var group = document.createElement('div');
      group.className = 'announcement-bar__group';
      if (isClone) {
        group.setAttribute('aria-hidden', 'true');
      }

      ANNOUNCEMENTS.forEach(function (item) {
        var wrapper = document.createElement('span');
        wrapper.className = 'announcement-bar__item';

        var star = document.createElement('span');
        star.className = 'announcement-bar__star';
        star.setAttribute('aria-hidden', 'true');
        star.textContent = '\u2605';
        wrapper.appendChild(star);

        if (item.new) {
          var badge = document.createElement('span');
          badge.className = 'announcement-bar__badge';
          badge.textContent = 'NEW';
          wrapper.appendChild(badge);
        }

        var textNode = document.createElement('span');
        textNode.textContent = item.text;
        wrapper.appendChild(textNode);

        if (item.linkText && item.url) {
          var sep = document.createElement('span');
          sep.setAttribute('aria-hidden', 'true');
          sep.textContent = '\u00b7';
          wrapper.appendChild(sep);

          var basePath = document.documentElement.getAttribute('data-base-path') || '';
          var resolvedUrl = /^https?:\/\//i.test(item.url) || item.url.charAt(0) === '/'
            ? item.url
            : basePath + item.url;

          var link = document.createElement('a');
          link.className = 'announcement-bar__link';
          link.href = resolvedUrl;
          link.textContent = item.linkText + ' \u2192';
          if (isClone) {
            link.tabIndex = -1;
          }
          if (/^https?:\/\//i.test(item.url)) {
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
          }
          wrapper.appendChild(link);
        }

        group.appendChild(wrapper);
      });

      return group;
    }

    function updateDuration() {
      if (!track) return;
      var halfWidth = track.scrollWidth / 2;
      if (halfWidth > 0) {
        var seconds = Math.max(12, Math.round(halfWidth / SCROLL_SPEED_PX_PER_SEC));
        track.style.animationDuration = seconds + 's';
      }
    }

    if (track) {
      track.appendChild(buildGroup(false));
      track.appendChild(buildGroup(true));
      updateDuration();
      window.addEventListener('resize', updateDuration);
    }
  });
})();
