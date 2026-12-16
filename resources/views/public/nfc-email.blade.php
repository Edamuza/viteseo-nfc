@extends('layouts.public')
@section('title','Send Email')
@section('body')
<div class="card" style="text-align:center">
  <div class="hero-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m3 7 9 6 9-6"/></svg>
  </div>
  <p class="sub" style="margin:0 0 6px;text-transform:uppercase;letter-spacing:.09em;font-size:.74rem;font-weight:700">Email</p>
  <h1 style="font-size:1.28rem;margin:0 0 8px;overflow-wrap:anywhere">{{ $card->nfc_email_address }}</h1>
  @if ($card->nfc_email_subject)
    <p class="sub" style="margin:0 0 22px">Subject: {{ $card->nfc_email_subject }}</p>
  @else
    <p class="sub" style="margin:0 0 22px">Tap below to open your email app.</p>
  @endif
  <a class="primary" style="margin-top:0" href="{{ $mailto }}">Send Email</a>
  <p class="foot" style="margin-top:20px"><a href="{{ route('nfc.manage', $card->public_id) }}" style="color:var(--muted);font-weight:600">Your card? Manage it here</a></p>
</div>
@endsection
