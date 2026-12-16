@extends('layouts.public')
@section('title','Your profile page')
@section('wrapclass', $unlocked ? 'wide' : '')
@section('body')
<style>
  .editor-grid{display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:0 14px}
  .editor-grid > *{min-width:0}
  .wide-field{grid-column:1/-1}
  input[type=file]{
    width:100%;padding:10px;border:1px dashed var(--line-strong);border-radius:9px;
    background:#f9fafb;color:var(--text-soft);font-size:.9rem;font-family:inherit;
  }
  input[type=file]:focus-visible{outline:2px solid var(--accent);outline-offset:2px}
  input[type=file]::file-selector-button{
    margin-right:10px;padding:7px 13px;border-radius:8px;cursor:pointer;
    border:1px solid var(--line-strong);background:var(--surface);color:var(--text);
    font-size:.85rem;font-weight:550;font-family:inherit;
  }
  input[type=file]::file-selector-button:hover{background:var(--accent-soft);border-color:var(--accent)}
  .avatar-preview{width:72px;height:72px;border-radius:50%;object-fit:cover;border:1px solid var(--line);margin-top:8px}
  .cover-preview{width:100%;max-width:420px;height:auto;aspect-ratio:4/1;object-fit:cover;border-radius:9px;border:1px solid var(--line);margin-top:8px;display:block}
  .check{display:flex;align-items:center;gap:8px;font-weight:500}
  .links{margin-top:22px;padding-top:4px;border-top:1px solid var(--line)}
  .links-head{display:flex;align-items:center;justify-content:space-between;gap:12px}
  .links-head h2{font-size:1rem;margin:15px 0 7px}
  /* A real button, not a floating ×: input-height, red-bordered, with hover
     and focus states, sitting at the end of the label/URL line. */
  .remove-link{
    flex:0 0 auto;width:44px;align-self:stretch;min-height:46px;
    display:inline-flex;align-items:center;justify-content:center;
    border:1px solid var(--danger-line);border-radius:9px;cursor:pointer;
    background:var(--surface);color:var(--danger);font-size:1.15rem;line-height:1;
    font-family:inherit;transition:background .12s ease,border-color .12s ease;
  }
  .remove-link:hover{background:var(--danger-soft);border-color:var(--danger)}
  .remove-link:focus-visible{outline:2px solid var(--danger);outline-offset:2px}
  .status{background:var(--ok-soft);border:1px solid var(--ok-line);color:var(--ok-ink);padding:11px 13px;border-radius:9px;margin-bottom:18px}
  @media(max-width:560px){.editor-grid{grid-template-columns:minmax(0,1fr)}.wide-field{grid-column:auto}}
  .links{margin-top:26px;padding-top:8px;border-top-color:#eef0f3}
  .links-head h2{font-size:1rem;font-weight:700}
  /* Page style tiles: a picture of each look, the real radio underneath. */
  .themes{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:14px}
  .theme-tile{position:relative;display:flex;flex-direction:column;gap:2px;margin:0;padding:10px 10px 12px;
    border:1.5px solid #e1e4e9;border-radius:16px;background:var(--surface);cursor:pointer;
    transition:border-color .15s var(--ease),box-shadow .15s var(--ease)}
  .theme-tile:hover{border-color:#b9bfc9}
  .theme-tile:has(input:checked){border-color:var(--accent-ink);box-shadow:var(--ring)}
  .theme-tile:has(input:focus-visible){box-shadow:var(--ring);border-color:var(--accent-ink)}
  .theme-tile input{position:absolute;top:16px;right:16px;width:20px;height:20px;margin:0;accent-color:var(--accent-ink);z-index:1}
  .theme-swatch{position:relative;height:92px;border-radius:11px;margin-bottom:8px;overflow:hidden;display:flex;flex-direction:column;align-items:center;justify-content:center;gap:6px}
  .theme-swatch i{width:26px;height:26px;border-radius:50%}
  .theme-swatch b{height:7px;border-radius:4px;width:56%}
  .theme-swatch b + b{width:38%;opacity:.7}
  .theme-swatch--classic{background:#f1f2f5}
  .theme-swatch--classic::before{content:"";position:absolute;inset:14px 18px;background:#fff;border-radius:9px;box-shadow:0 2px 6px rgba(16,24,40,.08)}
  .theme-swatch--classic i{position:relative;background:#cfd4db}
  .theme-swatch--classic b{position:relative;background:#d9dde3}
  .theme-swatch--liquid-glass{background:radial-gradient(circle at 20% 15%,#6f5a96,transparent 55%),radial-gradient(circle at 85% 90%,#3a8f8c,transparent 55%),#322348}
  .theme-swatch--liquid-glass::before{content:"";position:absolute;inset:14px 18px;border-radius:9px;background:rgba(255,255,255,.16);
    border:1px solid rgba(255,255,255,.35);backdrop-filter:blur(6px);-webkit-backdrop-filter:blur(6px)}
  .theme-swatch--liquid-glass i{position:relative;background:rgba(255,255,255,.75)}
  .theme-swatch--liquid-glass b{position:relative;background:rgba(255,255,255,.6)}
  .theme-name{font-weight:700;font-size:.95rem;padding:0 2px}
  .theme-desc{color:var(--muted);font-size:.8rem;line-height:1.4;padding:0 2px}
  @media(max-width:380px){.themes{grid-template-columns:1fr}}
</style>

{{-- Profile is set up in the same three steps as the other card types; this
     page is both step 2 (the PIN) and step 3 (the details).

     The two-column grid goes on ONLY when there is a preview to put in the
     second column. Locked, this screen is one card and nothing else, and a
     grid with two tracks and one child squeezed that card into a sliver of
     the first track on every screen wide enough to have both. --}}
<div @class(['setup' => $unlocked])>
  @if ($unlocked)
    @include('public.partials.preview-live', [
      'kind' => 'profile',
      'avatarUrl' => $profile?->avatar_path ? asset('storage/'.$profile->avatar_path) : '',
      'coverUrl' => $profile?->cover_path ? asset('storage/'.$profile->cover_path) : '',
    ])
  @endif

  <div class="setup-main">
    <div class="card">
      @include('public.partials.steps', ['step' => $unlocked ? 3 : 2])

      @if ($unlocked)
        <h1>Your profile page</h1>
      @else
        <h1>Unlock your card</h1>
      @endif

      @if ($errors->any())
        <div class="err"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
      @endif
      @if (session('status'))<div class="status">{{ session('status') }}</div>@endif

      @if (! $unlocked)
        <form method="POST" action="{{ route('nfc.profile.edit.unlock', $card->public_id) }}">
          @csrf
          @include('public.partials.activation-pin')
          @include('public.partials.new-pin')
          <div class="actions">
            @include('public.partials.back-to-types')
            <button class="primary" type="submit">Continue</button>
          </div>
        </form>
      @else
        @php
          $linkRows = old('links');
          if ($linkRows === null) {
              $linkRows = $links->map(fn ($link) => ['title' => $link->title, 'url' => $link->url, 'icon' => $link->icon])->all();
          }
          if (count($linkRows) < 12) {
              $linkRows[] = ['title' => '', 'url' => '', 'icon' => ''];
          }
        @endphp
        <form method="POST" action="{{ route('nfc.profile.edit.update', $card->public_id) }}" enctype="multipart/form-data">
          @csrf
          @method('PATCH')
          <section class="form-section">
            <h2>Page style</h2>
            <p class="section-sub">Changes only the look. Everything you fill in below appears in either style.</p>
            {{-- Real radio buttons under the tiles: keyboard, screen readers
                 and no-JS all work as with the old dropdown, same field. --}}
            @php $currentTheme = old('theme', $profile?->theme()->value ?? \App\Enums\ProfileTheme::DEFAULT->value); @endphp
            <div class="themes" role="radiogroup" aria-label="Page style">
              @foreach (\App\Enums\ProfileTheme::ordered() as $themeOption)
                <label class="theme-tile">
                  <input type="radio" name="theme" value="{{ $themeOption->value }}" @checked($currentTheme === $themeOption->value)>
                  <span class="theme-swatch theme-swatch--{{ $themeOption->value }}" aria-hidden="true"><i></i><b></b><b></b></span>
                  <span class="theme-name">{{ $themeOption->label() }}</span>
                  <span class="theme-desc">{{ $themeOption->description() }}</span>
                </label>
              @endforeach
            </div>
            @include('public.partials.page-colour', [
              'photoColor'  => $profile?->photoColor() ?? \App\Models\NfcProfile::DEFAULT_BRAND_COLOR,
              'coverColor'  => $coverColor ?? null,
              'colorSource' => old('color_source', $profile?->colorSource() ?? \App\Models\NfcProfile::SOURCE_PHOTO),
              'customColor' => \App\Models\NfcProfile::hexOrNull(old('custom_color', $profile?->customColor())) ?? '',
            ])
          </section>
          <section class="form-section">
            <h2>About you</h2>
            <p class="section-sub">Your name is the only thing people must see.</p>
            <div class="editor-grid">
            <div>
              <label for="display_name">Your name</label>
              <input id="display_name" name="display_name" type="text" maxlength="120"
                     placeholder="e.g. John Doe" value="{{ old('display_name', $profile?->display_name) }}">
            </div>
            <div>
              <label for="username">Username <span class="opt">(optional)</span></label>
              <input id="username" name="username" type="text" maxlength="60"
                     placeholder="e.g. johndoe" value="{{ old('username', $profile?->username) }}">
            </div>
            <div class="wide-field">
              <label for="headline">What you do <span class="opt">(optional)</span></label>
              <input id="headline" name="headline" type="text" maxlength="200"
                     placeholder="e.g. Owner at Acme Inc." value="{{ old('headline', $profile?->headline) }}">
            </div>
            <div>
              <label for="location">Where you are <span class="opt">(optional)</span></label>
              <input id="location" name="location" type="text" maxlength="100"
                     placeholder="e.g. Manila" value="{{ old('location', $profile?->location) }}">
            </div>
            <div>
              <label for="tagline">Short line about you <span class="opt">(optional)</span></label>
              <input id="tagline" name="tagline" type="text" maxlength="200"
                     placeholder="e.g. Always happy to connect" value="{{ old('tagline', $profile?->tagline) }}">
            </div>
            </div>
          </section>
          <section class="form-section">
            <h2>How to reach you</h2>
            <p class="section-sub">Shown as Call and Email buttons under your name.</p>
            <div class="editor-grid">
            <div>
              <label for="phone">Contact number <span class="opt">(optional)</span></label>
              <input id="phone" name="phone" type="tel" maxlength="40"
                     placeholder="+63 917 123 4567" value="{{ old('phone', $profile?->phone) }}">
            </div>
            <div>
              <label for="email">Email <span class="opt">(optional)</span></label>
              <input id="email" name="email" type="email" maxlength="190"
                     placeholder="john@example.com" value="{{ old('email', $profile?->email) }}">
            </div>
            </div>
          </section>
          <section class="form-section">
            <h2>Main button</h2>
            <p class="section-sub">Optional. One coloured button beside Share, such as Book a call. Fill in both or neither.</p>
            <div class="editor-grid">
            <div>
              <label for="cta_label">Button beside Share <span class="opt">(optional)</span></label>
              <input id="cta_label" name="cta_label" type="text" maxlength="40"
                     placeholder="e.g. Book a table" value="{{ old('cta_label', $profile?->cta_label) }}">
            </div>
            <div>
              <label for="cta_url">Where the button goes</label>
              <input id="cta_url" name="cta_url" type="url" inputmode="url" maxlength="500"
                     placeholder="https://…" value="{{ old('cta_url', $profile?->cta_url) }}">
            </div>
            </div>
          </section>
          <section class="form-section">
            <h2>Photos</h2>
            <p class="section-sub">Up to 5 MB each. You can crop and centre a photo right after picking it.</p>
            <div class="editor-grid">
            <div class="wide-field">
              <label for="avatar">Your photo <span class="opt">(round, beside your name)</span></label>
              <input id="avatar" name="avatar" type="file" accept="image/jpeg,image/png,image/webp" data-crop>
              @if ($profile?->avatar_path)
                <img class="avatar-preview" src="{{ asset('storage/'.$profile->avatar_path) }}" alt="Your current photo">
                <label class="check"><input name="remove_avatar" type="checkbox" value="1"> Remove this photo</label>
              @endif
            </div>
            <div class="wide-field">
              <label for="cover">Cover photo <span class="opt">(across the top, same size as a LinkedIn background)</span></label>
              <input id="cover" name="cover" type="file" accept="image/jpeg,image/png,image/webp" data-cover-crop>
              @if ($profile?->cover_path)
                <img class="cover-preview" src="{{ asset('storage/'.$profile->cover_path) }}" alt="Your current cover">
                <label class="check"><input name="remove_cover" type="checkbox" value="1"> Remove this cover</label>
              @endif
            </div>
            </div>
          </section>

          <section class="links">
            <div class="links-head">
              <h2>Your links</h2>
              <button class="ghost" id="add-link" type="button" style="width:auto;margin:0;padding:8px 14px">+ Add link</button>
            </div>
            <p class="sub">Up to 12 links.</p>
            <div id="link-rows">
              @foreach ($linkRows as $index => $link)
                <div class="linkrow">
                  <input class="t" name="links[{{ $index }}][title]" type="text" maxlength="120"
                         value="{{ $link['title'] ?? '' }}" placeholder="Link name" aria-label="Link name">
                  <input name="links[{{ $index }}][url]" type="url" maxlength="500"
                         value="{{ $link['url'] ?? '' }}" placeholder="https://example.com" aria-label="Link address">
                  <button class="remove-link" type="button" aria-label="Remove link">&times;</button>
                  <select name="links[{{ $index }}][icon]" aria-label="Logo">
                    <option value="">Pick automatically</option>
                    @foreach (\App\Services\LinkPlatform::iconChoices() as $key => $label)
                      <option value="{{ $key }}" @selected(($link['icon'] ?? '') === $key)>{{ $label }}</option>
                    @endforeach
                  </select>
                </div>
              @endforeach
            </div>
          </section>

          <div class="actions">
            @include('public.partials.back-to-types')
            <button class="primary" type="submit">Save and go live</button>
          </div>
        </form>
        <template id="link-template">
          <div class="linkrow">
            <input class="t" name="links[__INDEX__][title]" type="text" maxlength="120" placeholder="Link name" aria-label="Link name">
            <input name="links[__INDEX__][url]" type="url" maxlength="500" placeholder="https://example.com" aria-label="Link address">
            <button class="remove-link" type="button" aria-label="Remove link">&times;</button>
            <select name="links[__INDEX__][icon]" aria-label="Logo">
              <option value="">Pick automatically</option>
              @foreach (\App\Services\LinkPlatform::iconChoices() as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
              @endforeach
            </select>
          </div>
        </template>
        <script>
          (() => {
            const rows = document.getElementById('link-rows');
            const add = document.getElementById('add-link');
            const template = document.getElementById('link-template');
            const remove = event => {
              const button = event.target.closest('.remove-link');
              if (button) button.closest('.linkrow').remove();
            };
            rows.addEventListener('click', remove);
            add.addEventListener('click', () => {
              if (rows.children.length >= 12) return;
              const index = Date.now().toString();
              rows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index));
            });
          })();
        </script>
      @endif

      @include('public.partials.card-id')
    </div>
  </div>
</div>
@include('partials.photo-cropper')
@include('partials.cover-cropper')
@endsection
