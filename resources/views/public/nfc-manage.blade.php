@extends('layouts.public')
@section('title','My card')
@section('body')
<style>
  .status{background:var(--ok-soft);border:1px solid var(--ok-line);color:var(--ok-ink);padding:11px 13px;border-radius:9px;margin-bottom:18px}
  .sect{margin-top:26px;padding-top:18px;border-top:1px solid var(--line)}
  .sect h2{font-size:.95rem;margin:0 0 2px}
  .sect-sub{color:var(--muted);font-size:.85rem;margin:0 0 2px;line-height:1.45}
  /* The one thing most owners came to do, first and largest. */
  .edit-hero{display:flex;align-items:center;gap:14px;margin:14px 0 0;padding:16px;border-radius:16px;text-decoration:none;
    background:var(--accent);color:var(--on-accent);box-shadow:0 1px 0 rgba(255,255,255,.35) inset,0 10px 24px -12px rgba(14,125,121,.6);
    transition:transform .1s var(--ease),box-shadow .15s var(--ease)}
  .edit-hero:hover{text-decoration:none;background:var(--accent-press)}
  .edit-hero:active{transform:scale(.985)}
  .edit-hero:focus-visible{outline:none;box-shadow:var(--ring)}
  .edit-ico{flex:0 0 auto;width:46px;height:46px;border-radius:13px;display:grid;place-items:center;background:rgba(255,255,255,.45)}
  .edit-ico svg{width:22px;height:22px}
  .edit-text{flex:1;min-width:0}
  .edit-title{display:block;font-weight:700;font-size:1.05rem}
  .edit-sub{display:block;font-size:.85rem;font-weight:500;opacity:.85;line-height:1.4}
  .edit-go{flex:0 0 auto;width:20px;height:20px}
  .live-row{display:flex;align-items:center;gap:10px;margin-top:12px;padding:6px 6px 6px 14px;border:1px solid var(--line);border-radius:12px;background:#fbfcfd}
  .live-row .dot{width:8px;height:8px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,.18);flex:0 0 auto}
  .live-url{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.88rem;color:var(--text-soft)}
  .live-btn{flex:0 0 auto;min-height:38px;display:inline-flex;align-items:center;padding:6px 14px;border-radius:9px;border:1px solid var(--line-strong);
    background:var(--surface);color:var(--text);font-size:.84rem;font-weight:650}
  .live-btn:hover{text-decoration:none;border-color:var(--accent);color:var(--accent-ink)}
  .tag-link{display:block;margin-top:8px;text-align:center;padding:8px}
  .delete-card summary{color:var(--danger-ink);font-weight:600;cursor:pointer}
  .delete-card .sect-sub{margin-top:10px}
  .delete-card button.primary{color:var(--danger-ink);background:var(--danger-soft);border:1px solid var(--danger-line)}
</style>
{{-- Deliberately sparse. This page used to open with its own title, then
     repeat the current mode and its description, then head a list that
     already carries a Current badge - three ways of saying one thing, above
     a paragraph promising nothing would be lost. The list says it all. --}}
<div class="card">
  @if (session('status'))<div class="status">{{ session('status') }}</div>@endif
  @if ($errors->any())
    <div class="err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  @if (! $unlocked)
    <div class="head">
      @include('public.partials.back-button', [
        'href' => route('nfc.show', $card->public_id), 'label' => 'Back to my card', 'iconOnly' => true,
      ])
      <h1>Manage your card</h1>
    </div>
    <p class="sub">Enter your PIN to edit your card, see who taps it, and more.</p>
    <form method="POST" action="{{ route('nfc.manage.unlock', $card->public_id) }}">
      @csrf
      @include('public.partials.activation-pin')
      @include('public.partials.new-pin')
      <button class="primary" type="submit">Continue</button>
    </form>
  @else
    <div class="head">
      @include('public.partials.back-button', [
        'href' => route('nfc.show', $card->public_id), 'label' => 'Back to my card', 'iconOnly' => true,
      ])
      <h1>Manage your card</h1>
      @if (filled($card->card_name))
        <p class="sub" style="overflow-wrap:anywhere">{{ $card->card_name }}</p>
      @endif
    </div>

    @php
      // The editor for what the card does right now. Editing lives here, in
      // the owner's one place for their card, rather than as a separate door
      // on the public page.
      $now = $card->nfcMode();
      $editHref = match ($now) {
          \App\Enums\NfcMode::Profile => route('nfc.profile.edit', $card->public_id),
          \App\Enums\NfcMode::Links, \App\Enums\NfcMode::Contact, \App\Enums\NfcMode::Phone
              => route('nfc.setup', [$card->public_id, $now->value]),
          default => null,
      };
      $editLabel = match ($now) {
          \App\Enums\NfcMode::Profile => 'Edit your profile',
          \App\Enums\NfcMode::Links   => 'Edit your links',
          \App\Enums\NfcMode::Contact => 'Edit your contact card',
          \App\Enums\NfcMode::Phone   => 'Edit your phone number',
          default => 'Edit your card',
      };
      $editSub = match ($now) {
          \App\Enums\NfcMode::Profile => 'Name, photo, cover, links and page style.',
          \App\Enums\NfcMode::Links   => 'Your buttons and the title above them.',
          \App\Enums\NfcMode::Contact => 'The details saved to people\'s phones.',
          default => 'What people see when they tap.',
      };
    @endphp

    @if ($editHref)
      <a class="edit-hero" href="{{ $editHref }}">
        <span class="edit-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4z"/><path d="m13.5 6.5 4 4"/></svg></span>
        <span class="edit-text"><span class="edit-title">{{ $editLabel }}</span><span class="edit-sub">{{ $editSub }}</span></span>
        <svg class="edit-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
      </a>
    @endif

    <div class="live-row">
      <i class="dot" aria-hidden="true"></i>
      <span class="live-url">{{ preg_replace('#^https?://#', '', $card->nfcUrl()) }}</span>
      <a class="live-btn" href="{{ route('nfc.show', $card->public_id) }}">View</a>
    </div>
    <a class="tag-link" href="{{ route('nfc.write', $card) }}">Write to my tag</a>

    <div class="sect">
      <h2>Change what your card does</h2>
      <p class="sect-sub">Switch to another type. Your current details are kept.</p>
    @foreach (\App\Enums\NfcMode::selfSetup() as $mode)
      <div class="choice {{ $card->nfcMode() === $mode ? 'now' : '' }}">
        <a class="choice-go"
           href="{{ $mode === \App\Enums\NfcMode::Profile
                ? route('nfc.profile.edit', $card->public_id)
                : route('nfc.setup', [$card->public_id, $mode->value]) }}">
          @include('public.partials.choice-icon')
          <span>
            <span class="ct">{{ $mode->label() }}</span>
            <span class="cd">{{ $mode->description() }}</span>
          </span>
          @if ($card->nfcMode() === $mode)
            <span class="now-badge">Current</span>
          @else
            <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
          @endif
        </a>
        <button class="eye" type="button" data-preview="{{ $mode->value }}"
                aria-label="Preview {{ $mode->label() }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></svg>
          Preview
        </button>
      </div>
    @endforeach
    </div>

    <div class="sect">
      <h2>Insights</h2>
      <div class="choice">
        <a class="choice-go" href="{{ route('nfc.insights', $card->public_id) }}">
          <span class="choice-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span>
          <span>
            <span class="ct">See your card's traffic</span>
            <span class="cd">Views, taps vs scans, devices, and which links people open.</span>
          </span>
          <svg class="arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
        </a>
      </div>
    </div>

    <div class="sect">
      <h2>Change PIN</h2>
      <form method="POST" action="{{ route('nfc.manage.pin', $card->public_id) }}">
        @csrf
        <label for="new_pin">New 6-digit PIN</label>
        <input class="pin" id="new_pin" name="new_pin" type="tel" inputmode="numeric"
               maxlength="6" autocomplete="new-password" placeholder="New PIN" required>
        <label for="new_pin_confirmation">Repeat new PIN</label>
        <input class="pin" id="new_pin_confirmation" name="new_pin_confirmation" type="tel" inputmode="numeric"
               maxlength="6" autocomplete="new-password" placeholder="Repeat new PIN" required>
        <button class="primary" type="submit">Change PIN</button>
      </form>
    </div>

    @if ($card->isOwnerAdded())
      <details class="sect delete-card" @if ($errors->hasAny(['delete_pin', 'confirm_delete'])) open @endif>
        <summary>Delete this card</summary>
        <p class="sect-sub">This permanently removes your links, photos, details and tap history. The web address on your tag will stop working.</p>
        <form method="POST" action="{{ route('nfc.manage.delete', $card) }}">
          @csrf
          <label for="delete_pin">Enter your PIN again</label>
          <input class="pin" id="delete_pin" name="delete_pin" type="password" inputmode="numeric"
                 pattern="[0-9]{6}" maxlength="6" autocomplete="off" required>
          <label><input type="checkbox" name="confirm_delete" value="1" required> I understand this can’t be undone.</label>
          <button class="primary" type="submit">Delete this card</button>
        </form>
      </details>
    @endif

  @endif

  @include('public.partials.card-id')
</div>
@if ($unlocked)
  @include('public.partials.preview-dialogs')
@endif
@endsection
