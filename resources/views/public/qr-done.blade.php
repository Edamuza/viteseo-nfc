@extends('layouts.public')
@section('title','QR code is live')
@section('topbar_back')
  <a class="topbar-back" href="{{ url('/') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>Home</span>
  </a>
@endsection
@section('body')
<div class="card" style="text-align:center">
  <div class="step-kicker-wrap">
    <p class="step-kicker is-done">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
      All set · QR code is live
    </p>
  </div>
  <ol class="steps" aria-label="QR setup progress" style="text-align:left">
    <li class="done"><span class="bar"></span><span>1. PIN &amp; link</span></li>
    <li class="done" aria-current="step"><span class="bar"></span><span>2. Ready to scan</span></li>
  </ol>

  <div class="celebrate" aria-hidden="true">
    <div class="ok">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
    </div>
    <span class="sparks"><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i></span>
  </div>

  <h1>Your QR code is live</h1>
  <p class="sub">Scan your QR code with any phone camera to try it.</p>

  @if ($card->qrIsConfigured())
    <div class="live-url" style="text-align:left">
      <i class="dot" aria-hidden="true"></i>
      <span>{{ $card->qr_destination }}</span>
      <button type="button" data-copy-url="{{ $card->qr_destination }}">Copy link</button>
    </div>

    <div class="actions">
      <a class="btn-2" href="{{ url('/') }}">Home</a>
      <a class="primary" href="{{ $card->qr_destination }}" target="_blank" rel="noopener noreferrer">Open link</a>
    </div>
  @else
    <a class="primary" href="{{ url('/') }}">Back to home</a>
  @endif

  @include('public.partials.card-id')
</div>
@endsection
