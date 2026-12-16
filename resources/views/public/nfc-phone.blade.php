@extends('layouts.public')
@section('title','Call')
@section('body')
<div class="card" style="text-align:center">
  <div class="hero-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
  </div>
  <p class="sub" style="margin:0 0 6px;text-transform:uppercase;letter-spacing:.09em;font-size:.74rem;font-weight:700">Phone number</p>
  <h1 style="font-size:1.5rem;margin:0 0 8px;overflow-wrap:anywhere">{{ $display }}</h1>
  <p class="sub" style="margin:0 0 22px">Tap below to start a call.</p>
  <a class="primary" style="margin-top:0" href="tel:{{ $dialable }}">Call Now</a>
  <p class="foot" style="margin-top:20px"><a href="{{ route('nfc.manage', $card->public_id) }}" style="color:var(--muted);font-weight:600">Your card? Manage it here</a></p>
</div>
@endsection
