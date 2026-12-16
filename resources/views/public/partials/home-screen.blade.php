{{-- "Add to Home Screen": any element with [data-a2hs] opens it.
     Android Chrome offers its own install prompt, which is used when it is
     there. iPhones have no such prompt, so the sheet shows the steps for the
     browser the visitor is actually in - including the in-app browsers of
     Messenger, Instagram and the rest, which cannot add to the home screen
     and have to hand the page to Safari first. Triggers hide themselves when
     the card is already open from the home screen. --}}
<dialog id="a2hs" aria-labelledby="a2hs-title">
  <form method="dialog" class="a2hs-x"><button aria-label="Close">&#10005;</button></form>
  <img class="a2hs-icon" src="{{ route('nfc.icon', [$card->public_id, 180]) }}?v={{ app(\App\Http\Controllers\Public\NfcHomeScreenController::class)->iconVersion($card) }}" alt="" width="64" height="64">
  <h2 id="a2hs-title">Add to Home Screen</h2>
  <p class="a2hs-sub">Keep this card on your phone like an app, one tap away.</p>

  <ol data-for="ios">
    <li>Tap the <b>Share</b> button
      <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-label="Share icon"><path d="M12 3v12M8 7l4-4 4 4"/><path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-7"/></svg>
      in your browser's toolbar.</li>
    <li>Scroll down and tap <b>Add to Home Screen</b>.</li>
    <li>Tap <b>Add</b>.</li>
  </ol>

  <ol data-for="inapp">
    <li>This app's built-in browser can't add to your home screen.</li>
    <li>Tap the <b>⋯</b> or <b>Share</b> menu and choose <b>Open in Safari</b> (or Open in browser).</li>
    <li>Then tap <b>Share</b> → <b>Add to Home Screen</b>.</li>
  </ol>

  <ol data-for="android">
    <li>Tap the <b>⋮</b> menu at the top right of your browser.</li>
    <li>Tap <b>Add to Home screen</b> or <b>Install app</b>.</li>
    <li>Tap <b>Add</b>.</li>
  </ol>

  <ol data-for="desktop">
    <li>Open this card on your phone: scan its QR code or tap the card.</li>
    <li>Then use <b>Add to Home Screen</b> from there.</li>
  </ol>

  <button type="button" class="a2hs-copy" data-for="inapp" data-copy-link>Copy link</button>
</dialog>
<style>
  #a2hs{border:0;border-radius:20px;padding:26px 22px 22px;width:min(360px,calc(100vw - 32px));color:#111827;background:#fff;
    font-family:"Exo 2",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;box-shadow:0 20px 60px rgba(0,0,0,.25);text-align:center}
  #a2hs::backdrop{background:rgba(17,24,39,.5);backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px)}
  #a2hs .a2hs-x{position:absolute;top:10px;right:10px;margin:0}
  #a2hs .a2hs-x button{width:34px;height:34px;border:0;border-radius:50%;background:#f1f2f5;color:#374151;font-size:14px;cursor:pointer}
  #a2hs .a2hs-icon{width:64px;height:64px;border-radius:15px;display:block;margin:0 auto 12px;box-shadow:0 2px 8px rgba(0,0,0,.15);object-fit:cover}
  #a2hs h2{font-size:1.25rem;margin:0 0 4px;font-weight:700;letter-spacing:-.01em}
  #a2hs .a2hs-sub{color:#6b7280;margin:0 0 16px;font-size:.92rem;line-height:1.4}
  #a2hs ol{text-align:left;margin:0;padding:0;list-style:none;counter-reset:s;display:none}
  #a2hs ol.on{display:block}
  #a2hs li{counter-increment:s;position:relative;padding:10px 0 10px 38px;border-top:1px solid #eef0f3;font-size:.95rem;line-height:1.4}
  #a2hs li:first-child{border-top:0}
  #a2hs li::before{content:counter(s);position:absolute;left:0;top:8px;width:26px;height:26px;border-radius:50%;background:#eafbfa;color:#0e7d79;font-weight:700;font-size:.85rem;display:grid;place-items:center}
  #a2hs li svg{vertical-align:-3px;color:#0a84ff}
  #a2hs .a2hs-copy{display:none;margin-top:14px;width:100%;padding:12px;border:0;border-radius:12px;background:#4fdbd7;color:#19414b;font:inherit;font-weight:650;cursor:pointer}
  #a2hs .a2hs-copy.on{display:block}
</style>
<script>
(function () {
  var dlg = document.getElementById('a2hs');
  if (!dlg || typeof dlg.showModal !== 'function') return;
  var ua = navigator.userAgent;
  var standalone = window.matchMedia('(display-mode: standalone)').matches || navigator.standalone === true;
  var triggers = document.querySelectorAll('[data-a2hs]');
  if (standalone) { triggers.forEach(function (t) { t.style.display = 'none'; }); return; }

  var ios = /iPhone|iPad|iPod/.test(ua) || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
  // Lower-case on purpose: the page must never print a brand's name (see
  // NfcProfileTest's spoofed-host checks).
  var inApp = /fban|fbav|fb_iab|instagram|line\/|linkedinapp|messenger|tiktok|musical_ly|snapchat|twitter|gsa\//i.test(ua);
  var which = ios ? (inApp ? 'inapp' : 'ios') : (/Android/.test(ua) ? 'android' : 'desktop');
  dlg.querySelectorAll('[data-for]').forEach(function (el) {
    el.classList.toggle('on', el.getAttribute('data-for') === which);
  });

  var prompt = null;
  window.addEventListener('beforeinstallprompt', function (e) { e.preventDefault(); prompt = e; });

  triggers.forEach(function (t) {
    t.addEventListener('click', function (e) {
      e.preventDefault();
      if (prompt) { prompt.prompt(); prompt = null; return; }
      dlg.showModal();
    });
  });
  dlg.addEventListener('click', function (e) { if (e.target === dlg) dlg.close(); });

  var copy = dlg.querySelector('[data-copy-link]');
  copy.addEventListener('click', function () {
    var url = @json($card->nfcUrl());
    (navigator.clipboard ? navigator.clipboard.writeText(url) : Promise.reject()).then(
      function () { copy.textContent = 'Link copied'; },
      function () { window.prompt('Copy this link:', url); }
    );
  });
})();
</script>
