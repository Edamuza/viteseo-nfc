@extends('layouts.public')
@section('title','Not set up yet')
@section('topbar_back')
  <a class="topbar-back" href="{{ url('/') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>Home</span>
  </a>
@endsection
@section('body')
{{-- Only ever reached by an empty card in a hidden type: every type a customer
     can choose routes to the setup chooser instead. --}}
<div class="card" style="text-align:center">
  <div class="hero-icon hero-icon--muted" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
  </div>
  <h1>Not set up yet</h1>
  <p class="sub" style="margin-bottom:20px">This card isn’t ready yet. Check back soon, or ask the person who gave you the card.</p>
  <a class="btn-2" href="{{ url('/') }}" style="width:100%">Go to ViteSEO home</a>
</div>
@endsection
