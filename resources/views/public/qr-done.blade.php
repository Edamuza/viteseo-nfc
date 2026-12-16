@extends('layouts.public')
@section('title','QR code is live')
@section('body')
<div class="card">
  <div class="ok" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></div>
  <h1 style="text-align:center">Your QR code is live</h1>
  @if ($card->qrIsConfigured())
    <p style="text-align:center"><code>{{ $card->qr_destination }}</code></p>
  @endif
  @include('public.partials.card-id')
</div>
@endsection
