{{-- Small behaviours every owner screen shares. Progressive enhancement
     only: each form posts and validates on the server exactly as before with
     JavaScript off; this just catches common mistakes sooner, announces status
     changes to screen readers, and stops a double tap from submitting twice. --}}
<script>
(function () {
  var live = document.getElementById('vs-live');
  function announce(text) {
    if (!live) return;
    live.textContent = '';
    window.setTimeout(function () { live.textContent = text; }, 30);
  }

  function showFieldError(el, text) {
    var box = el.parentNode.querySelector('.field-err[data-for="' + el.id + '"]');
    if (!box) {
      box = document.createElement('p');
      box.className = 'field-err';
      box.id = el.id + '-err';
      box.setAttribute('data-for', el.id);
      box.setAttribute('role', 'alert');
      el.insertAdjacentElement('afterend', box);
      var described = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
      if (described.indexOf(box.id) === -1) {
        described.push(box.id);
        el.setAttribute('aria-describedby', described.join(' '));
      }
    }
    box.textContent = text;
    box.hidden = !text;
    el.setAttribute('aria-invalid', text ? 'true' : 'false');
    el.setCustomValidity(text);
  }

  // PIN fields hold six digits and nothing else. Typing a space or pasting
  // "123 456" from a message should not cost the owner an attempt.
  document.querySelectorAll('input.pin').forEach(function (el) {
    el.setAttribute('pattern', '[0-9]{6}');
    el.addEventListener('paste', function (e) {
      var text = (e.clipboardData || window.clipboardData);
      text = text ? text.getData('text') : '';
      if (!text) return;
      e.preventDefault();
      el.value = text.replace(/\D+/g, '').slice(0, 6);
      el.dispatchEvent(new Event('input', { bubbles: true }));
    });
    el.addEventListener('input', function () {
      var digits = el.value.replace(/\D+/g, '').slice(0, 6);
      if (digits !== el.value) el.value = digits;
      if (el.value.length === 0 || el.value.length === 6) {
        showFieldError(el, '');
      }
      checkPinMatch();
    });
    el.addEventListener('blur', function () {
      if (el.value.length > 0 && el.value.length < 6) {
        showFieldError(el, 'Enter all 6 numbers for your PIN.');
      }
    });
  });

  // The two new-PIN fields: a mismatch is explained beside the field before
  // submitting, in plain words that tell you how to fix it.
  var pin = document.getElementById('new_pin');
  var again = document.getElementById('new_pin_confirmation');
  function checkPinMatch() {
    if (!pin || !again) return;
    // The universal PIN is refused by the server and never named here: no
    // public page may carry it (see SecurityTest).
    var mismatch = again.value.length === 6 && pin.value.length === 6 && again.value !== pin.value;
    showFieldError(again, mismatch ? 'Those two PINs don’t match. Enter the same 6 numbers in both boxes.' : '');
  }

  // One tap, one submit. The button keeps its label and gains a spinner, so
  // a slow connection reads as "working", not as "nothing happened".
  document.querySelectorAll('form').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (e.defaultPrevented) return;
      var button = e.submitter || form.querySelector('button[type=submit],button:not([type])');
      if (!button || !button.classList.contains('primary')) return;
      if (form.dataset.busy) { e.preventDefault(); return; }
      form.dataset.busy = '1';
      button.classList.add('is-busy');
      button.setAttribute('aria-busy', 'true');
    });
  });

  // Coming back with the Back button restores the page from cache with the
  // spinner still on it.
  window.addEventListener('pageshow', function () {
    document.querySelectorAll('form[data-busy]').forEach(function (f) { delete f.dataset.busy; });
    document.querySelectorAll('.is-busy').forEach(function (b) { b.classList.remove('is-busy'); b.removeAttribute('aria-busy'); });
  });

  // Photo pickers: wrap each file field in a tile that shows the current
  // picture and, once one is picked (or cropped), the new one. The input
  // itself is untouched - same id, name and listeners - and still covers the
  // whole tile, so keyboard, screen readers and the cropper work as before.
  var icon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><circle cx="9" cy="10.5" r="1.8"/><path d="m21 16-5-5-9 8"/></svg>';
  document.querySelectorAll('input[type=file]').forEach(function (input) {
    if (input.closest('.picker')) return;
    var wide = input.id === 'cover';
    var current = input.parentNode.querySelector(wide ? '.cover-preview' : '.avatar-preview');
    var tile = document.createElement('div');
    tile.className = 'picker' + (wide ? ' picker--wide' : '');
    tile.innerHTML = '<span class="picker-thumb">' + icon + '</span><span class="picker-text"><span class="picker-title"></span><span class="picker-sub"></span></span><span class="picker-btn" aria-hidden="true"></span>';
    var thumb = tile.querySelector('.picker-thumb');
    var title = tile.querySelector('.picker-title');
    var sub = tile.querySelector('.picker-sub');
    var btn = tile.querySelector('.picker-btn');
    function show(url) {
      thumb.style.backgroundImage = url ? 'url("' + url.replace(/"/g, '%22') + '")' : '';
      thumb.classList.toggle('has-img', !!url);
    }
    var has = current && current.getAttribute('src');
    if (has) { show(has); current.hidden = true; }
    title.textContent = has ? (wide ? 'Change cover photo' : 'Change photo') : (wide ? 'Add a cover photo' : 'Add your photo');
    sub.textContent = has ? 'Tap to replace' : 'JPG, PNG or WebP';
    btn.textContent = has ? 'Change' : 'Choose';
    input.parentNode.insertBefore(tile, input);
    tile.appendChild(input);
    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (!file) return;
      title.textContent = wide ? 'New cover ready' : 'New photo ready';
      sub.textContent = 'Saved when you tap Save';
      btn.textContent = 'Change';
      var reader = new FileReader();
      reader.onload = function () { show(String(reader.result)); };
      reader.readAsDataURL(file);
    });
  });

  // Server errors are announced and brought into view if needed.
  var err = document.querySelector('.err');
  if (err) {
    err.setAttribute('role', 'alert');
    if (!err.hasAttribute('tabindex')) err.setAttribute('tabindex', '-1');
    var rect = err.getBoundingClientRect();
    if (rect.top < 0 || rect.top > window.innerHeight * 0.7) {
      var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      err.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
    }
  }

  // Copy-link buttons shared across done and manage screens.
  document.querySelectorAll('[data-copy-url]').forEach(function (btn) {
    if (!navigator.clipboard) { btn.hidden = true; return; }
    var original = btn.textContent;
    btn.addEventListener('click', function () {
      navigator.clipboard.writeText(btn.getAttribute('data-copy-url')).then(function () {
        btn.textContent = 'Copied';
        announce('Link copied to clipboard');
        window.setTimeout(function () { btn.textContent = original; }, 1800);
      });
    });
  });

  // The Card ID gets a copy button: it is what support asks for.
  document.querySelectorAll('.cardid code').forEach(function (code) {
    if (!navigator.clipboard) return;
    var b = document.createElement('button');
    b.type = 'button';
    b.className = 'copy-id';
    b.innerHTML = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="8.5" y="8.5" width="11" height="11" rx="2.5"/><path d="M15.5 8.5V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v7.5a2 2 0 0 0 2 2h2.5"/></svg><span>Copy</span>';
    b.setAttribute('aria-label', 'Copy card ID');
    b.addEventListener('click', function () {
      navigator.clipboard.writeText(code.textContent.trim()).then(function () {
        b.querySelector('span').textContent = 'Copied';
        announce('Card ID copied to clipboard');
        window.setTimeout(function () { b.querySelector('span').textContent = 'Copy'; }, 1800);
      });
    });
    code.insertAdjacentElement('afterend', b);
  });
})();
</script>
