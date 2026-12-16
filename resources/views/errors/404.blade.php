@extends('layouts.public')
@section('title','Page not found')
@section('topbar_back')
  <a class="topbar-back" href="{{ url('/') }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>Home</span>
  </a>
@endsection
@section('body')
<div class="card" style="text-align:center">
  <div class="hero-icon hero-icon--muted" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/><path d="M9.5 9.5a2 2 0 0 1 3.4 1.4c0 1.2-1.4 1.6-1.4 2.6"/><path d="M11 16h.01"/></svg>
  </div>
  <h1>We couldn’t find that page</h1>
  <p class="sub" style="margin-bottom:20px">Check the web address and try again. If you tapped a card, it may not be set up yet or may have been removed.</p>
  <a class="primary" style="margin-top:0" href="{{ url('/') }}">Go to home page</a>
</div>
@endsection
