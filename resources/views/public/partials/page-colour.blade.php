{{-- Page colour: where the colour behind the profile page comes from.

     Three sources, as real radio buttons (keyboard, screen readers and no-JS
     all work): the profile photo (every card's colour until now), the cover
     photo, or the owner's own colour. Picking a swatch, the colour wheel or
     typing a code all choose "My own colour". The server decides which ink
     reads on the colour (NfcProfile::toneFor); the script mirrors that only
     so the preview matches before saving.

     Expects: $photoColor (hex), $coverColor (hex or null), $colorSource,
     $customColor (hex or ''). --}}
@php
  $swatches = [
      ['#141414', 'Graphite'], ['#0f172a', 'Midnight'], ['#1e3a8a', 'Navy'], ['#0e7490', 'Ocean'],
      ['#0e7d79', 'Teal'], ['#14532d', 'Forest'], ['#4d5b2a', 'Olive'], ['#6b1f3a', 'Wine'],
      ['#4c1d95', 'Plum'], ['#b4532a', 'Terracotta'], ['#e9dcc6', 'Sand'],
      ['#f4d6d6', 'Blush'], ['#dbeafe', 'Sky'], ['#d1fae5', 'Mint'], ['#ffffff', 'White'],
  ];
@endphp
<div class="pc" id="pc" data-photo="{{ $photoColor }}" data-cover="{{ $coverColor ?? '' }}"
     data-default="{{ \App\Models\NfcProfile::DEFAULT_BRAND_COLOR }}">
  <h3 class="pc-title">Page colour</h3>
  <p class="pc-sub">The colour behind your page. Text turns light or dark by itself, so it always reads.</p>

  <div class="pc-sources" role="radiogroup" aria-label="Page colour">
    <label class="pc-src">
      <input type="radio" name="color_source" value="photo" @checked($colorSource === 'photo')>
      <span class="pc-dot" data-dot="photo" style="background:{{ $photoColor }}" aria-hidden="true"></span>
      <span class="pc-src-text"><b>Match my photo</b><small>From your profile photo</small></span>
    </label>
    <label class="pc-src" id="pc-src-cover" @if (! $coverColor) hidden @endif>
      <input type="radio" name="color_source" value="cover" @checked($colorSource === 'cover')>
      <span class="pc-dot" data-dot="cover" style="background:{{ $coverColor ?? 'transparent' }}" aria-hidden="true"></span>
      <span class="pc-src-text"><b>Match my cover</b><small>From your cover photo</small></span>
    </label>
    <label class="pc-src">
      <input type="radio" name="color_source" value="custom" @checked($colorSource === 'custom')>
      <span class="pc-dot pc-dot--custom" data-dot="custom" @if ($customColor) style="background:{{ $customColor }}" @endif aria-hidden="true"></span>
      <span class="pc-src-text"><b>My own colour</b><small>Any colour you like</small></span>
    </label>
  </div>

  <div class="pc-custom">
    <div class="pc-swatches" role="group" aria-label="Colours">
      @foreach ($swatches as [$hex, $name])
        <button type="button" class="pc-sw" data-hex="{{ $hex }}" style="background:{{ $hex }}"
                aria-label="{{ $name }}" aria-pressed="{{ $customColor === $hex && $colorSource === 'custom' ? 'true' : 'false' }}"
                title="{{ $name }}"></button>
      @endforeach
      <label class="pc-sw pc-wheel" title="Any colour">
        <input type="color" id="pc-picker" value="{{ $customColor ?: '#0e7d79' }}" aria-label="Choose any colour">
      </label>
    </div>
    <div class="pc-hex">
      <label for="custom_color">Colour code</label>
      <input id="custom_color" name="custom_color" type="text" value="{{ $customColor }}" maxlength="7"
             placeholder="#1f6feb" pattern="#[0-9a-fA-F]{6}" autocomplete="off" autocapitalize="off" spellcheck="false"
             aria-describedby="custom_color-hint"
             @error('custom_color') aria-invalid="true" @enderror>
    </div>
    <p class="pc-hint" id="custom_color-hint">Have a brand colour? Type its code, like #1f6feb.</p>
    @error('custom_color')<p class="field-err">{{ $message }}</p>@enderror
  </div>
</div>

<style>
  .pc{margin-top:22px;padding-top:20px;border-top:1px solid var(--line)}
  .pc-title{font-size:.95rem;font-weight:700;margin:0}
  .pc-sub{color:var(--muted);font-size:.85rem;line-height:1.45;margin:2px 0 12px}
  .pc-sources{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px}
  .pc-src{position:relative;display:flex;align-items:center;gap:11px;margin:0;padding:11px 12px;border:1px solid var(--line-strong);
    border-radius:14px;background:var(--surface);cursor:pointer;transition:border-color .15s var(--ease),box-shadow .15s var(--ease)}
  .pc-src[hidden]{display:none}
  .pc-src:hover{border-color:#b9bfc9}
  .pc-src:has(input:checked){border-color:var(--accent-ink);box-shadow:var(--ring)}
  .pc-src:has(input:focus-visible){border-color:var(--accent-ink);box-shadow:var(--ring)}
  .pc-src input{position:absolute;opacity:0;width:1px;height:1px;margin:0}
  .pc-dot{flex:0 0 auto;width:30px;height:30px;border-radius:50%;box-shadow:inset 0 0 0 1px rgba(17,24,39,.14)}
  .pc-dot--custom:not([style]){background:conic-gradient(#ef4444,#f59e0b,#eab308,#22c55e,#06b6d4,#3b82f6,#8b5cf6,#ec4899,#ef4444)}
  .pc-src-text{display:flex;flex-direction:column;min-width:0;line-height:1.25}
  .pc-src-text b{font-size:.9rem;font-weight:650}
  .pc-src-text small{color:var(--muted);font-size:.76rem;margin-top:2px}
  .pc-custom{margin-top:14px}
  .pc-swatches{display:grid;grid-template-columns:repeat(auto-fill,minmax(34px,1fr));gap:9px;max-width:360px}
  .pc-sw{position:relative;width:100%;aspect-ratio:1;min-width:34px;padding:0;margin:0;border:0;border-radius:50%;cursor:pointer;
    box-shadow:inset 0 0 0 1px rgba(17,24,39,.14);transition:transform .12s var(--ease)}
  .pc-sw:hover{transform:scale(1.08)}
  .pc-sw:focus-visible{outline:none;box-shadow:inset 0 0 0 1px rgba(17,24,39,.14),0 0 0 2px var(--surface),0 0 0 4px var(--accent-ink)}
  .pc-sw[aria-pressed="true"]{box-shadow:inset 0 0 0 1px rgba(17,24,39,.14),0 0 0 2px var(--surface),0 0 0 4px var(--accent-ink)}
  .pc-sw[aria-pressed="true"]::after{content:"";position:absolute;left:50%;top:50%;width:9px;height:5px;margin:-4px 0 0 -5px;
    border:solid var(--pc-check,#fff);border-width:0 0 2px 2px;transform:rotate(-45deg)}
  .pc-wheel{display:block;background:conic-gradient(#ef4444,#f59e0b,#eab308,#22c55e,#06b6d4,#3b82f6,#8b5cf6,#ec4899,#ef4444)}
  .pc-wheel:has(input:focus-visible){box-shadow:0 0 0 2px var(--surface),0 0 0 4px var(--accent-ink)}
  .pc-wheel input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;border:0;padding:0}
  .pc-hex{display:flex;align-items:center;gap:10px;margin-top:14px;max-width:300px}
  .pc-hex label{margin:0;font-size:.85rem;font-weight:600;white-space:nowrap}
  .pc-hex input{flex:1;min-width:0;font-family:ui-monospace,SFMono-Regular,Menlo,Consolas,monospace;letter-spacing:.04em;text-transform:lowercase}
  .pc-hint{color:var(--muted);font-size:.78rem;margin:6px 0 0}
  @media (max-width:599px){
    .pc-sources{grid-template-columns:1fr}
    .pc-swatches{grid-template-columns:repeat(auto-fill,minmax(32px,1fr));gap:8px}
  }
</style>

<script>
(function () {
  var root = document.getElementById('pc');
  if (! root) return;

  var HEX = /^#[0-9a-f]{6}$/i;
  var radios = root.querySelectorAll('input[name="color_source"]');
  var text = document.getElementById('custom_color');
  var picker = document.getElementById('pc-picker');
  var coverSrc = document.getElementById('pc-src-cover');
  var colors = { photo: root.dataset.photo, cover: root.dataset.cover || '', fallback: root.dataset.default };

  // Mirrors NfcProfile::luminance() and toneFor(): the preview must switch
  // ink exactly where the live page will.
  function luminance(hex) {
    var c = [1, 3, 5].map(function (i) {
      var v = parseInt(hex.substr(i, 2), 16) / 255;
      return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    });
    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
  }
  function tone(hex) {
    var l = luminance(hex);
    if (l <= 0.11) return { tone: 'deep', ink: '#e8f1ec', inkDim: '#a9c2b6' };
    var onWhite = 1.05 / (l + 0.05), onBlack = (l + 0.05) / (luminance('#0a0a0a') + 0.05);
    return onWhite >= onBlack
      ? { tone: 'mid', ink: '#ffffff', inkDim: onWhite >= 7 ? 'rgba(255,255,255,.82)' : '#ffffff' }
      : { tone: 'light', ink: '#0a0a0a', inkDim: onBlack >= 9 ? 'rgba(10,10,10,.7)' : '#0a0a0a' };
  }

  // Mirrors DominantColor: the commonest saturated colour of a 32x32 sample,
  // set to the same deep lightness. Used only for a photo picked but not yet
  // saved; the server works out the stored colour itself.
  function dominant(img) {
    try {
      var cv = document.createElement('canvas'); cv.width = cv.height = 32;
      var cx = cv.getContext('2d'); cx.drawImage(img, 0, 0, 32, 32);
      var d = cx.getImageData(0, 0, 32, 32).data, buckets = {}, best = null;
      for (var i = 0; i < d.length; i += 4) {
        var r = d[i], g = d[i + 1], b = d[i + 2];
        if (d[i + 3] < 8 || (r > 245 && g > 245 && b > 245) || (r < 15 && g < 15 && b < 15)) continue;
        if (hsl(r, g, b)[1] < 0.12) continue;
        var k = ((r >> 4) << 8) | ((g >> 4) << 4) | (b >> 4);
        var e = buckets[k] || (buckets[k] = { n: 0, r: 0, g: 0, b: 0 });
        e.n++; e.r += r; e.g += g; e.b += b;
        if (! best || e.n > best.n) best = e;
      }
      if (! best || best.n < 8) return colors.fallback;
      var h = hsl(Math.round(best.r / best.n), Math.round(best.g / best.n), Math.round(best.b / best.n));
      return rgbHex(h[0], Math.min(0.78, Math.max(0.35, h[1])), 0.21);
    } catch (e) { return colors.fallback; }
  }
  function hsl(r, g, b) {
    r /= 255; g /= 255; b /= 255;
    var max = Math.max(r, g, b), min = Math.min(r, g, b), d = max - min, l = (max + min) / 2;
    if (d === 0) return [0, 0, l];
    var s = d / (1 - Math.abs(2 * l - 1));
    var h = max === r ? ((g - b) / d) % 6 : max === g ? (b - r) / d + 2 : (r - g) / d + 4;
    return [(h * 60 + 360) % 360, s, l];
  }
  function rgbHex(h, s, l) {
    var c = (1 - Math.abs(2 * l - 1)) * s, x = c * (1 - Math.abs((h / 60) % 2 - 1)), m = l - c / 2, rgb;
    rgb = h < 60 ? [c, x, 0] : h < 120 ? [x, c, 0] : h < 180 ? [0, c, x] : h < 240 ? [0, x, c] : h < 300 ? [x, 0, c] : [c, 0, x];
    return '#' + rgb.map(function (v) { return ('0' + Math.round((v + m) * 255).toString(16)).slice(-2); }).join('');
  }

  function source() {
    var picked = root.querySelector('input[name="color_source"]:checked');
    return picked ? picked.value : 'photo';
  }
  function current() {
    var s = source(), custom = (text.value || '').trim();
    if (s === 'custom' && HEX.test(custom)) return custom.toLowerCase();
    if (s === 'cover' && colors.cover && ! coverSrc.hidden) return colors.cover;
    return colors.photo;
  }

  // The preview reads this on every render.
  window.vsPageColour = function () { var hex = current(); var t = tone(hex); t.bg = hex; return t; };

  function choose(value) {
    radios.forEach(function (r) { r.checked = r.value === value; });
  }
  function paint() {
    root.querySelector('[data-dot="photo"]').style.background = colors.photo;
    root.querySelector('[data-dot="cover"]').style.background = colors.cover || 'transparent';
    var custom = (text.value || '').trim().toLowerCase();
    var dot = root.querySelector('[data-dot="custom"]');
    if (HEX.test(custom)) dot.style.background = custom; else dot.removeAttribute('style');
    root.querySelectorAll('.pc-sw[data-hex]').forEach(function (b) {
      var on = source() === 'custom' && b.dataset.hex === custom;
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.style.setProperty('--pc-check', tone(b.dataset.hex).tone === 'light' ? '#0a0a0a' : '#fff');
    });
    text.setAttribute('aria-invalid', custom === '' || HEX.test(custom) ? 'false' : 'true');
  }
  function changed() {
    paint();
    text.dispatchEvent(new Event('change', { bubbles: true }));
  }

  root.querySelectorAll('.pc-sw[data-hex]').forEach(function (b) {
    b.addEventListener('click', function () {
      text.value = b.dataset.hex; picker.value = b.dataset.hex; choose('custom'); changed();
    });
  });
  picker.addEventListener('input', function () { text.value = picker.value.toLowerCase(); choose('custom'); changed(); });
  text.addEventListener('input', function () {
    var v = text.value.trim();
    if (v && v.charAt(0) !== '#') { v = '#' + v; text.value = v; }
    if (HEX.test(v)) { picker.value = v.toLowerCase(); choose('custom'); }
    paint();
  });
  radios.forEach(function (r) {
    r.addEventListener('change', function () {
      // "My own colour" with nothing picked yet starts from the wheel's colour,
      // so the choice is never an empty one the server would refuse.
      if (r.checked && r.value === 'custom' && ! HEX.test((text.value || '').trim())) text.value = picker.value.toLowerCase();
      paint();
    });
  });

  // A photo or cover picked in this form changes what "match" means at once.
  function watch(id, key, onPicked) {
    var input = document.getElementById(id);
    if (! input) return;
    input.addEventListener('change', function () {
      var file = input.files && input.files[0];
      if (! file) return;
      var url = URL.createObjectURL(file), img = new Image();
      img.onload = function () { colors[key] = dominant(img); URL.revokeObjectURL(url); if (onPicked) onPicked(); changed(); };
      img.src = url;
    });
  }
  function startWatching() {
    watch('avatar', 'photo');
    watch('cover', 'cover', function () { coverSrc.hidden = false; });
    var removeAvatar = document.querySelector('[name="remove_avatar"]');
    if (removeAvatar) {
      var saved = colors.photo;
      removeAvatar.addEventListener('change', function () { colors.photo = removeAvatar.checked ? colors.fallback : saved; changed(); });
    }
    var removeCover = document.querySelector('[name="remove_cover"]');
    if (removeCover) {
      removeCover.addEventListener('change', function () {
        coverSrc.hidden = removeCover.checked;
        if (removeCover.checked && source() === 'cover') choose('photo');
        changed();
      });
    }
    paint();
  }
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', startWatching); else startWatching();
})();
</script>
