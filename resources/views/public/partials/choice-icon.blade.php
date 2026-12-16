{{-- The icon tile for one card type ($mode), shared by the chooser and the
     manage page. Same 24px stroke style as the rest of the owner screens. --}}
@php
  $choiceIcons = [
      'profile' => '<rect x="3" y="4.5" width="18" height="15" rx="3"/><circle cx="9" cy="11" r="2.4"/><path d="M5.8 16.2c.7-1.6 1.9-2.4 3.2-2.4s2.5.8 3.2 2.4M14.5 10h3.5M14.5 13.5h2.5"/>',
      'links'   => '<path d="M10 14a4.5 4.5 0 0 0 6.4 0l3-3a4.5 4.5 0 0 0-6.4-6.4l-1.2 1.2"/><path d="M14 10a4.5 4.5 0 0 0-6.4 0l-3 3a4.5 4.5 0 0 0 6.4 6.4l1.2-1.2"/>',
      'contact' => '<path d="M7 3.5h11a2 2 0 0 1 2 2v13a2 2 0 0 1-2 2H7"/><path d="M7 3.5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2M4 8h2M4 12h2M4 16h2"/><circle cx="12.8" cy="10" r="2.3"/><path d="M9.6 16c.6-1.5 1.8-2.3 3.2-2.3S15.4 14.5 16 16"/>',
    ];
@endphp
<span class="choice-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">{!! $choiceIcons[$mode->value] ?? $choiceIcons['links'] !!}</svg></span>
