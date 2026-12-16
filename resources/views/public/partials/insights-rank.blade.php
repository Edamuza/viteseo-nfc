{{-- A ranked list with share bars. $rows from CardInsightsReport::rank(). --}}
@if ($rows === [])
  <p class="empty">Nothing in this period yet.</p>
@else
  <ul class="rank">
    @foreach ($rows as $row)
      <li>
        <span class="lbl">{{ $row['label'] }}</span>
        <span class="n">{{ number_format($row['count']) }}<small>{{ round($row['share'] * 100) }}%</small></span>
        <span class="track" aria-hidden="true"><span class="fill" style="width:{{ max(2, round($row['share'] * 100)) }}%"></span></span>
      </li>
    @endforeach
  </ul>
@endif
