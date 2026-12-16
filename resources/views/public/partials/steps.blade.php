{{-- Where the owner is in setup. $step is 1, 2 or 3. --}}
@php $stepLabels = [1 => 'Choose', 2 => 'Your PIN', 3 => 'Your details']; @endphp
<ol class="steps" aria-label="Setup progress">
  @foreach ($stepLabels as $n => $stepLabel)
    <li class="{{ $n < $step ? 'done' : ($n === $step ? 'now' : '') }}"
        @if ($n === $step) aria-current="step" @endif>
      <span class="bar"></span>
      <span>{{ $n }}. {{ $stepLabel }}</span>
    </li>
  @endforeach
</ol>
