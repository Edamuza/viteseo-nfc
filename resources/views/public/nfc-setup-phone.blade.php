@extends('layouts.public')
@section('title','Add your phone number')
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
<div class="setup">
  @include('public.partials.preview-live', ['kind' => 'phone'])

  <div class="setup-main">
    <div class="card">
      @include('public.partials.steps', ['step' => 3])

      <h1>Add your phone number</h1>
      <p class="sub">When someone taps your card, they’ll see your number with a one-tap Call button.</p>

      @if ($errors->any())
        <div class="err" role="alert" tabindex="-1"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif

      <form method="POST" action="{{ route('nfc.setup.phone', $card->public_id) }}" class="stagger">
        @csrf
        <label for="nfc_phone_number">Phone number</label>
        <input id="nfc_phone_number" name="nfc_phone_number" type="tel" autocomplete="tel"
               placeholder="+63 917 123 4567" aria-describedby="nfc_phone_number-hint"
               value="{{ old('nfc_phone_number', $card->nfc_phone_number) }}"
               @error('nfc_phone_number') aria-invalid="true" @enderror required autofocus>
        <span class="hint" id="nfc_phone_number-hint">Include your country code (like +63) so anyone can dial it from any phone.</span>

        <div class="actions">
          @include('public.partials.back-to-types')
          <button class="primary" type="submit">Save and go live</button>
        </div>
      </form>

      @include('public.partials.card-id')
    </div>
  </div>
</div>
@endsection
