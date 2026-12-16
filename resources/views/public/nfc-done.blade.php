@extends('layouts.public')
@section('title','Card is live')
@php
  $mode = $card->nfcMode();
  $hasPage = in_array($mode, [\App\Enums\NfcMode::Profile, \App\Enums\NfcMode::Links], true);
  $editHref = match ($mode) {
      \App\Enums\NfcMode::Profile => route('nfc.profile.edit', $card->public_id),
      \App\Enums\NfcMode::Links, \App\Enums\NfcMode::Contact, \App\Enums\NfcMode::Phone
          => route('nfc.setup', [$card->public_id, $mode->value]),
      default => route('nfc.manage', $card->public_id),
  };
@endphp
@section('topbar_back')
  <a class="topbar-back" href="{{ route('nfc.manage', $card->public_id) }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>Manage</span>
  </a>
@endsection
@section('body')
<style>
  .done-head{text-align:center}
  .done-head .sub{margin-bottom:18px}
  .done-note{margin:4px 0 8px;color:var(--text-soft);font-size:.98rem;font-weight:650}
  .next{margin:26px 0 0;padding:20px 0 0;border-top:1px solid #eef0f4}
  .next ul{list-style:none;margin:0;padding:0}
  .next-title{font-size:.76rem;font-weight:700;letter-spacing:.07em;text-transform:uppercase;color:var(--muted);margin:0 0 8px}
  .next li{display:flex;gap:14px;align-items:flex-start;padding:12px 0}
  .next li + li{border-top:1px solid #f1f3f6}
  .next .ni{flex:0 0 auto;width:40px;height:40px;border-radius:12px;display:grid;place-items:center;
    background:var(--accent-soft);color:var(--accent-ink);border:1px solid rgba(12,110,107,.1)}
  .next .ni svg{width:19px;height:19px}
  .next b{display:block;font-size:.95rem;margin-bottom:2px;color:var(--text)}
  .next p{margin:0;color:var(--muted);font-size:.87rem;line-height:1.48}
  .next a{font-weight:650}
</style>

<div class="card">
  <div class="done-head">
    <div class="step-kicker-wrap">
      <p class="step-kicker is-done">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        All set · Card is live
      </p>
    </div>

    <div class="celebrate" aria-hidden="true">
      <div class="ok">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
      </div>
      <span class="sparks"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
    </div>

    <h1>Your card is live</h1>
    <p class="done-note">Tap your card on any phone to try it.</p>
    <p class="sub">
      @if ($mode === \App\Enums\NfcMode::Contact)
        A tap opens a ready-to-save contact screen on the other person’s phone.
      @else
        Anyone who taps or scans it will see your {{ \Illuminate\Support\Str::lower($mode->label()) }}.
      @endif
    </p>
  </div>

  <div class="live-url">
    <i class="dot" aria-hidden="true"></i>
    <span>{{ preg_replace('#^https?://#', '', $card->nfcUrl()) }}</span>
    <button type="button" data-copy-url="{{ $card->nfcUrl() }}">Copy link</button>
  </div>

  {{-- A contact card has no page of its own - a tap opens the phone's
       contact screen - so there is no "Card owner?" link on it. This is
       where the owner learns the way back in. --}}
  @if ($mode === \App\Enums\NfcMode::Contact)
    <p class="hint" style="text-align:center;margin-top:12px">Bookmark this link to update your card later:<br>
      <a href="{{ route('nfc.manage', $card->public_id) }}">{{ route('nfc.manage', $card->public_id) }}</a></p>
  @endif

  <div class="actions">
    <a class="btn-2" href="{{ route('nfc.manage', $card->public_id) }}">Manage</a>
    <a class="primary" href="{{ route('nfc.show', $card->public_id) }}">See my card</a>
  </div>

  <section class="next">
    <h2 class="next-title">What’s next</h2>
    <ul>
      <li>
        <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 5.5h3"/><path d="M2.5 9a6 6 0 0 1 0 6M20 7.5a9 9 0 0 1 0 9" opacity=".7"/></svg></span>
        <div><b>Try a real tap</b><p>Hold your card against the top back of an iPhone, or the middle back of an Android, until a banner pops up.</p></div>
      </li>
      <li>
        <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20h4L19 9a2.8 2.8 0 0 0-4-4L4 16v4z"/><path d="m13.5 6.5 4 4"/></svg></span>
        <div><b>Edit or switch any time</b><p><a href="{{ $editHref }}">Edit your details</a> right away, or open <a href="{{ route('nfc.manage', $card->public_id) }}">Manage card</a> to switch what your card does or change your PIN.</p></div>
      </li>
      @if ($hasPage)
        <li>
          <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="3.5" width="7" height="7" rx="2"/><rect x="13.5" y="3.5" width="7" height="7" rx="2"/><rect x="3.5" y="13.5" width="7" height="7" rx="2"/><path d="M17 14v6M14 17h6"/></svg></span>
          <div><b>Keep it on your home screen</b><p>Open <a href="{{ route('nfc.show', $card->public_id) }}">your card</a>, tap Share, then Add to Home Screen so it’s always handy.</p></div>
        </li>
      @endif
      <li>
        <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span>
        <div><b>See who taps it</b><p>Check views, scans, and the links people click in <a href="{{ route('nfc.insights', $card->public_id) }}">Insights</a>.</p></div>
      </li>
    </ul>
  </section>

  @include('public.partials.card-id')
</div>
@endsection
