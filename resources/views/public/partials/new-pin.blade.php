{{-- Shown only while the card still answers to the universal PIN: the first
     successful setup or unlock replaces it with the owner's own. Grouped and
     titled, so it reads as one decision rather than two more boxes. --}}
@unless ($card->pinIsPersonalized())
  <div class="pin-group">
    <p class="pin-group-title">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4.5" y="10.5" width="15" height="10" rx="2.5"/><path d="M8 10.5V7.5a4 4 0 0 1 8 0v3"/></svg>
      Make the card yours
    </p>
    <span class="hint">Pick a PIN only you know. You'll use it whenever you change this card.</span>

    <label for="new_pin">Create your own 6-digit PIN</label>
    <input class="pin" id="new_pin" name="new_pin" type="tel" inputmode="numeric"
           maxlength="6" autocomplete="new-password" placeholder="New PIN" required
           @error('new_pin') aria-invalid="true" @enderror>

    <label for="new_pin_confirmation">Repeat your new PIN</label>
    <input class="pin" id="new_pin_confirmation" name="new_pin_confirmation" type="tel" inputmode="numeric"
           maxlength="6" autocomplete="new-password" placeholder="Repeat new PIN" required>
  </div>
@endunless
