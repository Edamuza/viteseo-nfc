@extends('layouts.public')
@section('title', 'Card deleted')
@section('body')
<div class="card">
  <h1>Card deleted</h1>
  <p class="sub">Tapping this tag will now show a “Not found” page. You can add it again any time and write a new web address to it.</p>
  <a class="primary" href="{{ route('add-card') }}">Add a card</a>
  <div class="foot"><a href="{{ route('home') }}">Home</a></div>
</div>
@endsection
