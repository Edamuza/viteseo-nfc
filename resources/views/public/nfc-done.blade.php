@extends('layouts.public')
@section('title','Card is live')
@section('body')
{{-- The last screen of setup. It used to congratulate the owner and stop;
     now it is where they learn the three things worth doing next - test it,
     keep it handy, and see who taps it - with each one a tap away. --}}
@php
  $mode = $card->nfcMode();
  $hasPage = in_array($mode, [\App\Enums\NfcMode::Profile, \App\Enums\NfcMode::Links], true);
@endphp
<style>
  .done-head{text-align:center}
  .done-head .sub{margin-bottom:18px}
  .live-url{display:flex;align-items:center;gap:8px;padding:6px 6px 6px 14px;border:1px solid var(--line);border-radius:12px;background:#fbfcfd}
  .live-url .dot{width:8px;height:8px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 3px rgba(34,197,94,.18);flex:0 0 auto}
  .live-url span{flex:1;min-width:0;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;font-size:.9rem;color:var(--text-soft);font-variant-numeric:tabular-nums}
  .live-url button{flex:0 0 auto;min-height:38px;padding:6px 12px;border:1px solid var(--line-strong);border-radius:9px;background:var(--surface);
    font:inherit;font-size:.82rem;font-weight:650;color:var(--text);cursor:pointer}
  .live-url button:hover{border-color:var(--accent);color:var(--accent-ink)}
  .next{margin:26px 0 0;padding:20px 0 0;border-top:1px solid #eef0f3}
  .next ul{list-style:none;margin:0;padding:0}
  .next-title{font-size:.78rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin:0 0 6px}
  .next li{display:flex;gap:14px;align-items:flex-start;padding:12px 0}
  .next li + li{border-top:1px solid #f3f4f6}
  .next .ni{flex:0 0 auto;width:38px;height:38px;border-radius:11px;display:grid;place-items:center;background:var(--accent-soft);color:var(--accent-ink)}
  .next .ni svg{width:19px;height:19px}
  .next b{display:block;font-size:.95rem;margin-bottom:2px}
  .next p{margin:0;color:var(--muted);font-size:.86rem;line-height:1.45}
  .next a{font-weight:650}
</style>

<div class="card">
  <div class="done-head">
    <div class="ok" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
    <h1>Your card is live</h1>
    <p class="sub">
      @if ($mode === \App\Enums\NfcMode::Contact)
        A tap now opens the save-contact screen on the other person's phone.
      @else
        Anyone who taps or scans it now sees your {{ \Illuminate\Support\Str::lower($mode->label()) }}.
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
    <p class="hint" style="text-align:center;margin-top:12px">To change your card later, open this address &mdash; worth bookmarking:<br>
      <a href="{{ route('nfc.manage', $card->public_id) }}">{{ route('nfc.manage', $card->public_id) }}</a></p>
  @endif

  <div class="actions">
    <a class="btn-2" href="{{ route('nfc.manage', $card->public_id) }}">Change</a>
    <a class="primary" href="{{ route('nfc.show', $card->public_id) }}">See my card</a>
  </div>

  <section class="next">
  <h2 class="next-title">What's next</h2>
  <ul>
    <li>
      <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="6.5" y="2.5" width="11" height="19" rx="2.5"/><path d="M10.5 5.5h3"/><path d="M2.5 9a6 6 0 0 1 0 6M20 7.5a9 9 0 0 1 0 9" opacity=".7"/></svg></span>
      <div><b>Test it with your phone</b><p>Hold the card to the top back of an iPhone, or the middle back of an Android, until a notice pops up.</p></div>
    </li>
    @if ($hasPage)
      <li>
        <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><rect x="3.5" y="3.5" width="7" height="7" rx="2"/><rect x="13.5" y="3.5" width="7" height="7" rx="2"/><rect x="3.5" y="13.5" width="7" height="7" rx="2"/><path d="M17 14v6M14 17h6"/></svg></span>
        <div><b>Keep it on your home screen</b><p>Open <a href="{{ route('nfc.show', $card->public_id) }}">your card</a>, tap Share, then Add to Home Screen.</p></div>
      </li>
    @endif
    <li>
      <span class="ni" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></span>
      <div><b>See who taps it</b><p>Views, scans and the links people open, in <a href="{{ route('nfc.insights', $card->public_id) }}">Insights</a>.</p></div>
    </li>
  </ul>
  </section>

  @include('public.partials.card-id')
</div>
<script>
  (function () {
    var b = document.querySelector('[data-copy-url]');
    if (!b) return;
    if (!navigator.clipboard) { b.hidden = true; return; }
    b.addEventListener('click', function () {
      navigator.clipboard.writeText(b.getAttribute('data-copy-url')).then(function () {
        b.textContent = 'Copied';
        setTimeout(function () { b.textContent = 'Copy link'; }, 1600);
      });
    });
  })();
</script>
@endsection
