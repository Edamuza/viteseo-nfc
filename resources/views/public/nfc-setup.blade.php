@extends('layouts.public')
@section('title','Add your links')
@section('wrapclass','wide')
@php
  $backHref = $card->nfcModeIsConfigured()
      ? route('nfc.manage', $card->public_id)
      : route('nfc.show', $card->public_id);
@endphp
@section('topbar_back')
  <a class="topbar-back" href="{{ $backHref }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>{{ $card->nfcModeIsConfigured() ? 'Manage' : 'Choices' }}</span>
  </a>
@endsection
@section('body')
{{-- Step 3 of 3: details only. The PIN was settled on the unlock screen, so
     everything here is about the card itself, beside a preview that redraws
     on every keystroke. --}}
<div class="setup">
  @include('public.partials.preview-live', ['kind' => 'links'])

  <div class="setup-main">
    <div class="card">
      @include('public.partials.steps', ['step' => 3])

      <h1>Add your links</h1>
      <p class="sub">Add one link to open it straight away, or two or more to show a clean list of buttons.</p>

      @if ($errors->any())
        <div class="err" role="alert" tabindex="-1"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif

      <form method="POST" action="{{ route('nfc.store', $card->public_id) }}">
        @csrf

        <section class="form-section">
          <h2>Page header</h2>
          <p class="section-sub">Shown at the top when you have two or more links.</p>

          <label for="page_title">Title at the top <span class="opt">(optional)</span></label>
          <input id="page_title" name="page_title" type="text" maxlength="120"
                 placeholder="e.g. Acme Coffee" value="{{ old('page_title', $card->nfc_page_title) }}"
                 @error('page_title') aria-invalid="true" @enderror>

          <label for="page_subtitle">One line under the title <span class="opt">(optional)</span></label>
          <input id="page_subtitle" name="page_subtitle" type="text" maxlength="200"
                 placeholder="e.g. Open daily, 8am to 6pm" value="{{ old('page_subtitle', $card->nfc_page_subtitle) }}"
                 @error('page_subtitle') aria-invalid="true" @enderror>
        </section>

        <section class="form-section">
          <h2>Your links</h2>
          <p class="section-sub">Give each button a short name and paste its web address starting with https://.</p>

          <div id="links" style="margin-top:12px">
            @php
              // Prefilled with the card's saved links when switching from the
              // manage page; a fresh card starts with one empty row.
              $existing = ($existingLinks ?? collect())
                  ->map(fn ($l) => ['title' => $l->title, 'url' => $l->url, 'icon' => (string) $l->icon])
                  ->values()->all();
              $old = old('links', $existing ?: [['title'=>'','url'=>'','icon'=>'']]);
            @endphp
            @foreach ($old as $i => $row)
              <div class="linkrow">
                <input class="t" name="links[{{ $i }}][title]" type="text" placeholder="e.g. Instagram" aria-label="Link name" maxlength="120" value="{{ $row['title'] ?? '' }}" required>
                <input name="links[{{ $i }}][url]" type="url" inputmode="url" placeholder="https://example.com" aria-label="Link web address" value="{{ $row['url'] ?? '' }}" required>
                @if ($i > 0)
                  <button class="remove-link" type="button" aria-label="Remove link">&times;</button>
                @endif
                <select class="ico" name="links[{{ $i }}][icon]" aria-label="Logo">
                  <option value="">Pick automatically</option>
                  @foreach (\App\Services\LinkPlatform::iconChoices() as $key => $label)
                    <option value="{{ $key }}" @selected(($row['icon'] ?? '') === $key)>{{ $label }}</option>
                  @endforeach
                </select>
              </div>
            @endforeach
          </div>
          <button type="button" class="ghost" id="add">+ Add another link</button>
        </section>

        <div class="actions">
          @include('public.partials.back-to-types')
          <button class="primary" type="submit">Save and go live</button>
        </div>
      </form>

      @include('public.partials.card-id')
    </div>
  </div>
</div>

<script>
// Progressive enhancement only: the form works with one link if JS is off.
(function () {
  var wrap = document.getElementById('links');
  var i = wrap.querySelectorAll('.linkrow').length;
  wrap.addEventListener('click', function (e) {
    var rm = e.target.closest('.remove-link');
    if (rm && wrap.querySelectorAll('.linkrow').length > 1) {
      rm.closest('.linkrow').remove();
    }
  });
  document.getElementById('add').addEventListener('click', function () {
    if (wrap.querySelectorAll('.linkrow').length >= 12) return;
    var row = document.createElement('div');
    row.className = 'linkrow';
    var t = document.createElement('input');
    t.className = 't'; t.type = 'text'; t.placeholder = 'e.g. Website';
    t.maxLength = 120; t.required = true; t.setAttribute('aria-label', 'Link name'); t.name = 'links[' + i + '][title]';
    var u = document.createElement('input');
    u.type = 'url'; u.inputMode = 'url'; u.placeholder = 'https://example.com'; u.required = true;
    u.setAttribute('aria-label', 'Link web address'); u.name = 'links[' + i + '][url]';
    var rm = document.createElement('button');
    rm.className = 'remove-link'; rm.type = 'button'; rm.setAttribute('aria-label', 'Remove link'); rm.innerHTML = '&times;';
    // Clone the first row's logo select so the choices stay in one place.
    var s = wrap.querySelector('select.ico').cloneNode(true);
    s.name = 'links[' + i + '][icon]'; s.selectedIndex = 0;
    row.appendChild(t); row.appendChild(u); row.appendChild(rm); row.appendChild(s); wrap.appendChild(row);
    i++; t.focus();
  });
})();
</script>
@endsection
