@extends('layouts.public')
@section('title','Unlock your card')
@section('body')
{{-- Step 2 of 3. The PIN is the only question on this screen on purpose: the
     details screen that follows should be about the card, not about security. --}}
<div class="card">
  @include('public.partials.steps', ['step' => 2])

  <h1>Unlock your card</h1>

  @if ($errors->any())
    <div class="err"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form method="POST" action="{{ route('nfc.setup.unlock', [$card->public_id, $mode->value]) }}">
    @csrf
    @include('public.partials.activation-pin')
    @include('public.partials.new-pin')
    <div class="actions">
      @include('public.partials.back-to-types')
      <button class="primary" type="submit">Continue</button>
    </div>
  </form>

  @include('public.partials.card-id')
</div>
@endsection
