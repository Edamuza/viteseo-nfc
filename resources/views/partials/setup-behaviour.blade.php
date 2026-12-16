{{-- Small behaviours every owner screen shares. Progressive enhancement
     only: each form posts and validates on the server exactly as before with
     JavaScript off; this just catches the common mistakes sooner and stops a
     double tap from submitting twice. --}}
<script>
(function () {
  // PIN fields hold six digits and nothing else. Typing a space or pasting
  // "123 456" from a message should not cost the owner an attempt.
  document.querySelectorAll('input.pin').forEach(function (el) {
    el.setAttribute('pattern', '[0-9]{6}');
    el.addEventListener('input', function () {
      var digits = el.value.replace(/\D+/g, '').slice(0, 6);
      if (digits !== el.value) el.value = digits;
      check();
    });
  });

  // The two new-PIN fields: a mismatch is said beside the field, before the
  // round trip, in the same words the server would use.
  var pin = document.getElementById('new_pin');
  var again = document.getElementById('new_pin_confirmation');
  function message(el, text) {
    var box = el.parentNode.querySelector('.field-err[data-for="' + el.id + '"]');
    if (!box) {
      box = document.createElement('p');
      box.className = 'field-err';
      box.id = el.id + '-err';
      box.setAttribute('data-for', el.id);
      box.setAttribute('aria-live', 'polite');
      el.insertAdjacentElement('afterend', box);
      el.setAttribute('aria-describedby', ((el.getAttribute('aria-describedby') || '') + ' ' + box.id).trim());
    }
    box.textContent = text;
    box.hidden = !text;
    el.setAttribute('aria-invalid', text ? 'true' : 'false');
    el.setCustomValidity(text);
  }
  function check() {
    if (!pin || !again) return;
    // The universal PIN is refused by the server and never named here: no
    // public page may carry it (see SecurityTest).
    var mismatch = again.value.length === 6 && pin.value.length === 6 && again.value !== pin.value;
    message(again, mismatch ? 'The two PINs don’t match.' : '');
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

  // Server errors are announced, not only shown.
  var err = document.querySelector('.err');
  if (err) err.setAttribute('role', 'alert');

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
        setTimeout(function () { b.querySelector('span').textContent = 'Copy'; }, 1600);
      });
    });
    code.insertAdjacentElement('afterend', b);
  });
})();
</script>
