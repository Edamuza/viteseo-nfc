{{-- Lets a visitor save this card to their home screen as an app icon.
     Free and account-less: the stand-in for a Wallet pass. --}}
@php
  $a2hsVersion = app(\App\Http\Controllers\Public\NfcHomeScreenController::class)->iconVersion($card);
  $a2hsName = \App\Http\Controllers\Public\NfcHomeScreenController::appName($card);
@endphp
<link rel="manifest" href="{{ route('nfc.manifest', $card->public_id) }}">
<link rel="apple-touch-icon" href="{{ route('nfc.icon', [$card->public_id, 180]) }}?v={{ $a2hsVersion }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-title" content="{{ $a2hsName }}">
