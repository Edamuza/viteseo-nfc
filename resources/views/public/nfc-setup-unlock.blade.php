@extends('layouts.public')
@section('title','Unlock your card')
@php
  $backHref = $card->nfcModeIsConfigured()
      ? route('nfc.manage', $card->public_id)
      : route('nfc.show', $card->public_id);
  $nextStep = match ($mode) {
      \App\Enums\NfcMode::Links => 'add your links',
      \App\Enums\NfcMode::Contact => 'fill in your contact card',
      \App\Enums\NfcMode::Phone => 'add your phone number',
      default => 'add your details',
  };
@endphp
@section('topbar_back')
  <a class="topbar-back" href="{{ $backHref }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>{{ $card->nfcModeIsConfigured() ? 'Manage' : 'Choices' }}</span>
  </a>
@endsection
@section('body')
{{-- Step 2 of 3. The PIN is the only question on this screen on purpose: the
     details screen that follows should be about the card, not about security. --}}
<div class="card">
  @include('public.partials.steps', ['step' => 2])

  <h1>Unlock your card</h1>
  <p class="sub">Your PIN keeps this card safe so only you can edit it. Next, you’ll {{ $nextStep }}.</p>

  @if ($errors->any())
    <div class="err" role="alert" tabindex="-1"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form method="POST" action="{{ route('nfc.setup.unlock', [$card->public_id, $mode->value]) }}" class="stagger">
    @csrf
    @include('public.partials.activation-pin')
    @include('public.partials.new-pin')
    <div class="actions">
      @include('public.partials.back-to-types')
      <button class="primary" type="submit">Continue to details</button>
    </div>
  </form>

  @include('public.partials.card-id')
</div>
@endsection
