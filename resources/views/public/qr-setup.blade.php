@extends('layouts.public')
@section('title','Set up this QR code')
@section('topbar_back')
  <a class="topbar-back" href="{{ url('/') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>Home</span>
  </a>
@endsection
@section('body')
<div class="card">
  <ol class="steps" aria-label="QR setup progress">
    <li class="now" aria-current="step"><span class="bar"></span><span>1. PIN &amp; link</span></li>
    <li><span class="bar"></span><span>2. Ready to scan</span></li>
  </ol>

  <h1>Set up your QR code</h1>
  <p class="sub">Choose the web address that opens when someone scans your QR code. Your PIN makes sure only you can set it up.</p>

  @if ($errors->any())
    <div class="err" role="alert" tabindex="-1"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form method="POST" action="{{ route('qr.store', $card->public_id) }}" class="stagger">
    @csrf
    {{-- The PIN is verified against the card, and the card's PIN changes the
         first time its owner sets up the NFC side. Calling it the "activation
         PIN" after that point sends them hunting for the printed number that
         no longer works. --}}
    @include('public.partials.activation-pin', ['autofocus' => false])

    <label for="destination">Where should the QR code go?</label>
    <input id="destination" name="destination" type="url" inputmode="url"
           placeholder="https://example.com" value="{{ old('destination') }}"
           aria-describedby="destination-hint"
           @error('destination') aria-invalid="true" @enderror required>
    <span class="hint" id="destination-hint">Paste the full link starting with https://</span>

    <button class="primary" type="submit">Save and go live</button>
  </form>

  @include('public.partials.card-id')
</div>
@endsection
