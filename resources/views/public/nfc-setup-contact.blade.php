@extends('layouts.public')
@section('title','Fill in your contact card')
@section('wrapclass','wide')
@php
  // What the card's profile page offers. Any field left blank below is filled
  // from it on every tap (see ContactCard), so the form shows those values as
  // placeholders and the preview draws them.
  $fb = $fromProfile ?? [];
  $ownPhoto = $contactProfile?->photo_path;
  $profilePhoto = isset($fb['photo_path']) ? asset('storage/'.$fb['photo_path']) : '';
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
<style>
  input[type=file]{
    width:100%;padding:10px;border:1px dashed var(--line-strong);border-radius:10px;
    background:var(--surface-soft);color:var(--text-soft);font-size:.9rem;font-family:inherit;
  }
  input[type=file]:focus-visible{outline:2px solid var(--accent-ink);outline-offset:2px}
  input[type=file]::file-selector-button{
    margin-right:10px;padding:7px 13px;border-radius:8px;cursor:pointer;
    border:1px solid var(--line-strong);background:var(--surface);color:var(--text);
    font-size:.85rem;font-weight:600;font-family:inherit;
  }
  input[type=file]::file-selector-button:hover{background:var(--accent-soft);border-color:var(--accent-ink)}
  .avatar-preview{width:72px;height:72px;border-radius:50%;object-fit:cover;border:1px solid var(--line);margin-top:8px}
  .check{display:flex;align-items:center;gap:8px;font-weight:550;cursor:pointer}
  .from-profile{display:flex;align-items:center;gap:12px;margin:0 0 18px;padding:12px 14px;
    border:1px solid var(--accent-line);border-radius:12px;background:var(--accent-soft);font-size:.88rem;color:var(--text-soft);line-height:1.45}
  .from-profile img{width:40px;height:40px;border-radius:50%;object-fit:cover;flex:0 0 auto;border:1px solid rgba(12,110,107,.16)}
  .photo-note{margin:7px 0 0;font-size:.84rem;color:var(--muted)}
</style>
<div class="setup">
  @include('public.partials.preview-live', [
    'kind' => 'contact',
    'avatarUrl' => $ownPhoto ? asset('storage/'.$ownPhoto) : $profilePhoto,
    'avatarFallback' => $profilePhoto,
  ])

  <div class="setup-main">
    <div class="card">
      @include('public.partials.steps', ['step' => 3])

      <h1>Fill in your contact card</h1>
      <p class="sub">{{ isset($fb['first_name']) ? 'Every box is optional. Tapping your card opens a ready-to-save contact on the other phone.' : 'A name or company is enough. Tapping your card opens a ready-to-save contact on the other phone.' }}</p>

      @if ($fb)
        <div class="from-profile">
          @if ($profilePhoto)<img src="{{ $profilePhoto }}" alt="">@endif
          <span>Anything you leave blank comes from your profile page, and updates automatically when it changes.</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="err" role="alert" tabindex="-1"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
      @endif

      <form method="POST" action="{{ route('nfc.setup.contact', $card->public_id) }}" enctype="multipart/form-data">
        @csrf

        <section class="form-section">
          <h2>Who you are</h2>
          <p class="section-sub">How your name and role will appear in someone’s Contacts app.</p>

          <label for="first_name">First name</label>
          <input id="first_name" name="first_name" type="text" maxlength="80" autocomplete="given-name" autofocus
                 placeholder="{{ $fb['first_name'] ?? 'e.g. John' }}" data-fallback="{{ $fb['first_name'] ?? '' }}"
                 value="{{ old('first_name', $contactProfile?->first_name) }}"
                 @error('first_name') aria-invalid="true" @enderror>

          <label for="last_name">Last name <span class="opt">(optional)</span></label>
          <input id="last_name" name="last_name" type="text" maxlength="80" autocomplete="family-name"
                 placeholder="e.g. Doe" value="{{ old('last_name', $contactProfile?->last_name) }}"
                 @error('last_name') aria-invalid="true" @enderror>

          <label for="job_title">What you do <span class="opt">(optional)</span></label>
          <input id="job_title" name="job_title" type="text" maxlength="120" autocomplete="organization-title"
                 placeholder="{{ $fb['job_title'] ?? 'e.g. Owner' }}" data-fallback="{{ $fb['job_title'] ?? '' }}"
                 value="{{ old('job_title', $contactProfile?->job_title) }}">

          <label for="company">Company or shop name <span class="opt">{{ isset($fb['first_name']) ? '(optional)' : '(optional if you gave a name)' }}</span></label>
          <input id="company" name="company" type="text" maxlength="150" autocomplete="organization"
                 placeholder="{{ $fb['company'] ?? 'e.g. Acme Inc.' }}" data-fallback="{{ $fb['company'] ?? '' }}"
                 value="{{ old('company', $contactProfile?->company) }}">
        </section>

        <section class="form-section">
          <h2>How to reach you</h2>
          <p class="section-sub">Saved directly into their phone book.</p>

          <label for="mobile_phone">Mobile number <span class="opt">(optional)</span></label>
          <input id="mobile_phone" name="mobile_phone" type="tel" autocomplete="tel"
                 placeholder="{{ $fb['mobile_phone'] ?? '+63 917 123 4567' }}" data-fallback="{{ $fb['mobile_phone'] ?? '' }}"
                 value="{{ old('mobile_phone', $contactProfile?->mobile_phone) }}"
                 @error('mobile_phone') aria-invalid="true" @enderror>

          <label for="personal_email">Email <span class="opt">(optional)</span></label>
          <input id="personal_email" name="personal_email" type="text" inputmode="email" autocomplete="email" maxlength="190"
                 placeholder="{{ $fb['personal_email'] ?? 'e.g. john@example.com' }}" data-fallback="{{ $fb['personal_email'] ?? '' }}"
                 value="{{ old('personal_email', $contactProfile?->personal_email) }}"
                 @error('personal_email') aria-invalid="true" @enderror>

          <label for="website">Website <span class="opt">(optional)</span></label>
          <input id="website" name="website" type="url" inputmode="url" placeholder="https://example.com" maxlength="500"
                 value="{{ old('website', $contactProfile?->website) }}"
                 @error('website') aria-invalid="true" @enderror>

          {{-- id="avatar" is what the preview listens to for a picked photo. --}}
          <label for="avatar">Your photo <span class="opt">(optional &mdash; JPG, PNG or WebP, up to 5 MB)</span></label>
          <input id="avatar" name="photo" type="file" accept="image/jpeg,image/png,image/webp" data-crop>
          @if ($ownPhoto)
            <img class="avatar-preview" src="{{ asset('storage/'.$ownPhoto) }}" alt="Your current photo">
            <label class="check"><input name="remove_photo" type="checkbox" value="1">
              Remove this photo{{ $profilePhoto ? ' (your profile photo is used instead)' : '' }}</label>
          @elseif ($profilePhoto)
            <p class="photo-note">Leave this empty to use your profile photo.</p>
          @endif
        </section>

        <div class="actions">
          @include('public.partials.back-to-types')
          <button class="primary" type="submit">Save and go live</button>
        </div>
      </form>

      @include('public.partials.card-id')
    </div>
  </div>
</div>
@include('partials.photo-cropper')
@endsection
