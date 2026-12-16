{{-- The PIN that proves this is the owner's card. One copy, used by every
     unlock screen.

     autocomplete="off", not "one-time-code": this PIN never arrives by SMS,
     and one-time-code makes iPhones suggest the latest text-message code,
     which is never the right number. --}}
@php $pinHintId = 'activation_pin-hint'; @endphp
<label for="activation_pin">{{ $card->pinIsPersonalized() ? 'Your card PIN' : 'Activation PIN' }}</label>
<input class="pin" id="activation_pin" name="activation_pin" type="tel" inputmode="numeric"
       maxlength="6" autocomplete="off" placeholder="6-digit PIN" required
       aria-describedby="{{ $pinHintId }}"
       @error('activation_pin') aria-invalid="true" @enderror
       @if ($autofocus ?? true) autofocus @endif>
<span class="hint" id="{{ $pinHintId }}">
  @if ($card->pinIsPersonalized())
    The PIN you created when you set up this card.
  @else
    The 6-digit PIN that came with your card.
  @endif
  Forgot it? Ask whoever gave you the card, and give them the Card ID below.
</span>
