@extends('layouts.public')
@section('title', 'Insights')
@section('wrapclass', 'wide')
@section('topbar_back')
  <a class="topbar-back" href="{{ route('nfc.manage', $card->public_id) }}">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18 9 12l6-6"/></svg>
    <span>Manage</span>
  </a>
@endsection
@section('body')
@php
  use App\Models\CardEvent;
  use App\Services\CardInsightsReport as R;

  $t = $report['totals'];
  $p = $report['previous'];
  $days = $report['days'];
  $daily = $report['daily'];
  $maxDay = max(1, max(array_column($daily, 'views') ?: [0]));
  $maxHour = max(1, max($report['hours']));
  $nDays = count($daily);

  // One tile per number an owner asks about. The change line compares with
  // the same-length period just before; "new" when there was nothing then.
  $tiles = [
    ['Views',           $t[CardEvent::VIEW],         $p[CardEvent::VIEW] ?? 0,         'Times your card page was opened'],
    ['Visitors',        $report['uniques'],          null,                              'Different people, counted per day'],
    ['Link clicks',     $t[CardEvent::CLICK],        $p[CardEvent::CLICK] ?? 0,        $report['clickRate'] !== null ? round($report['clickRate'] * 100).'% of views led to a click' : 'Taps on your links and buttons'],
    ['Contacts saved',  $t[CardEvent::CONTACT_SAVE], $p[CardEvent::CONTACT_SAVE] ?? 0, 'Downloads of your contact card'],
  ];
  if ($walletUrl || $t[CardEvent::WALLET_ADD] > 0) {
    $tiles[] = ['Wallet passes', $t[CardEvent::WALLET_ADD], $p[CardEvent::WALLET_ADD] ?? 0, 'Added to Apple Wallet'];
  }

  // Bar chart geometry, in viewBox units; the SVG scales to its box.
  $W = 720; $H = 180; $gap = $nDays > 40 ? 1 : 2;
  $bw = ($W - $gap * ($nDays - 1)) / max(1, $nDays);
@endphp
<style>
  .ins-head{display:flex;align-items:center;gap:12px;flex-wrap:wrap;justify-content:space-between;margin-bottom:18px}
  .ins-head h1{margin:0;text-align:left}
  .ins-head .sub{margin:3px 0 0;text-align:left}
  .ins-title{display:flex;align-items:center;gap:12px}
  .ins-title .btn-2{position:static;flex:0 0 auto;min-height:44px;width:44px;padding:0;border-radius:50%}
  .range{display:inline-flex;background:#eef1f5;border-radius:11px;padding:3px;gap:2px}
  .range a{padding:8px 13px;border-radius:8px;color:var(--text-soft);font-size:.875rem;font-weight:650;min-height:38px;display:inline-flex;align-items:center}
  .range a:hover{text-decoration:none;color:var(--text)}
  .range a[aria-current=page]{background:var(--surface);color:var(--text);box-shadow:0 1px 3px rgba(12,26,29,.12)}
  .tiles{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px}
  @media (min-width:760px){.tiles{grid-template-columns:repeat({{ count($tiles) }},minmax(0,1fr))}}
  .tile{border:1px solid var(--line);border-radius:14px;padding:15px 15px 13px;background:var(--surface)}
  .tile .k{font-size:var(--t-label);color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.06em}
  .tile .v{font-size:1.9rem;font-weight:700;letter-spacing:-.02em;line-height:1.15;margin-top:4px;font-variant-numeric:tabular-nums;color:var(--text)}
  .tile .d{font-size:.82rem;color:var(--muted);margin-top:3px;line-height:1.38}
  .chg{font-weight:700}
  .chg.up{color:var(--ok-ink)} .chg.down{color:var(--danger-ink)} .chg.flat,.chg.new{color:var(--muted)}
  .panel{border:1px solid var(--line);border-radius:14px;padding:18px;margin-top:12px;background:var(--surface)}
  .panel h2{font-size:.98rem;margin:0 0 2px;color:var(--text)}
  .panel .note{color:var(--muted);font-size:.83rem;margin:0 0 12px;line-height:1.45}
  .grid2{display:grid;gap:12px}
  @media (min-width:760px){.grid2{grid-template-columns:1fr 1fr}.grid2 .panel{margin-top:0}.grid2{margin-top:12px}}
  .chart{position:relative}
  .chart svg{display:block;width:100%;height:auto;overflow:visible}
  .chart .bar{fill:var(--accent-ink);transform-box:fill-box;transform-origin:bottom;animation:vsBarGrow .45s var(--ease) both}
  .chart .bar.zero{fill:#e5e8ee;animation:none}
  .chart .hit{fill:transparent;cursor:pointer}
  .chart g:hover .bar,.chart g.on .bar,.chart g:focus-visible .bar{fill:#074c4a}
  .chart g:focus-visible{outline:none}
  .chart .grid{stroke:#eef0f4;stroke-width:1}
  @keyframes vsBarGrow{from{transform:scaleY(0)}to{transform:scaleY(1)}}
  .xaxis{display:flex;justify-content:space-between;color:var(--muted);font-size:.78rem;margin-top:6px;font-variant-numeric:tabular-nums}
  .tip{position:absolute;pointer-events:none;background:#111827;color:#fff;font-size:.8125rem;padding:6px 10px;border-radius:8px;white-space:nowrap;transform:translate(-50%,-100%);margin-top:-8px;opacity:0;transition:opacity .12s var(--ease);box-shadow:0 6px 16px rgba(12,26,29,.22)}
  .tip.on{opacity:1}
  .rank{list-style:none;margin:0;padding:0}
  .rank li{display:grid;grid-template-columns:minmax(0,1fr) auto;gap:3px 10px;padding:8px 0;border-top:1px solid #f1f3f6;font-size:.9rem}
  .rank li:first-child{border-top:0}
  .rank .lbl{overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
  .rank .lbl small{color:var(--muted);font-size:.76rem;margin-left:6px}
  .rank .n{font-variant-numeric:tabular-nums;font-weight:650}
  .rank .n small{color:var(--muted);font-weight:500;margin-left:6px}
  .rank .track{grid-column:1 / -1;height:6px;border-radius:3px;background:#eef1f5;overflow:hidden}
  .rank .fill{display:block;height:100%;border-radius:3px;background:var(--accent-ink)}
  .empty{color:var(--muted);font-size:.9rem;padding:6px 0;margin:0}
  .first{border:1.5px dashed var(--line-strong);border-radius:14px;padding:24px 20px;text-align:center;margin-top:12px;background:var(--surface-soft)}
  .first strong{display:block;font-size:1.05rem;margin-bottom:5px;color:var(--text)}
  .first p{color:var(--muted);margin:0;font-size:.9rem;line-height:1.5}
  details.tbl{margin-top:12px;font-size:.86rem}
  details.tbl summary{cursor:pointer;color:var(--accent-ink);font-weight:650}
  details.tbl table{width:100%;border-collapse:collapse;margin-top:8px}
  details.tbl th,details.tbl td{text-align:left;padding:5px 6px;border-top:1px solid #f1f3f6;font-variant-numeric:tabular-nums}
  details.tbl td+td,details.tbl th+th{text-align:right}
  .ins-foot{color:var(--muted);font-size:.82rem;margin:18px 0 0;line-height:1.55;text-align:left}
  .wallet{display:flex;align-items:center;gap:12px;justify-content:space-between;flex-wrap:wrap}
  .wallet a.btn-wallet{display:inline-flex;align-items:center;gap:8px;min-height:44px;background:#0c1a1d;color:#fff;border-radius:11px;padding:10px 16px;font-weight:650;font-size:.9rem;transition:background .15s var(--ease)}
  .wallet a.btn-wallet:hover{text-decoration:none;background:#1a3238}
</style>

<div class="card">
  <div class="ins-head">
    <div class="ins-title">
      @include('public.partials.back-button', [
        'href' => route('nfc.manage', $card->public_id), 'label' => 'Back to manage', 'iconOnly' => true,
      ])
      <div>
        <h1>Insights</h1>
        <p class="sub">{{ $report['from']->format('M j') }} – {{ $report['to']->format('M j, Y') }} · Card {{ $card->public_id }}</p>
      </div>
    </div>
    <nav class="range" aria-label="Date range">
      @foreach (R::RANGES as $r)
        <a href="{{ route('nfc.insights', [$card->public_id, 'range' => $r]) }}" @if ($r === $days) aria-current="page" @endif>{{ $r }} days</a>
      @endforeach
    </nav>
  </div>

  <div class="tiles">
    @foreach ($tiles as [$label, $now, $before, $desc])
      @php $c = $before === null ? false : R::change($now, $before); @endphp
      <div class="tile">
        <div class="k">{{ $label }}</div>
        <div class="v">{{ number_format($now) }}</div>
        <div class="d">
          @if ($c === null && $now > 0)
            <span class="chg new">New this period</span> ·
          @elseif ($c !== null && $c !== false)
            @php $pct = (int) round($c * 100); @endphp
            <span class="chg {{ $pct > 0 ? 'up' : ($pct < 0 ? 'down' : 'flat') }}">{{ $pct > 0 ? '▲ +' : ($pct < 0 ? '▼ ' : '') }}{{ $pct }}%</span>
            <span class="sr-only">vs previous {{ $days }} days</span> ·
          @endif
          {{ $desc }}
        </div>
      </div>
    @endforeach
  </div>

  @if ($report['allTime'] === 0)
    <div class="first">
      <strong>No visits yet</strong>
      <p>Tap your card on a phone, or share its link — visits show up here right away.<br>
         Your own visits while unlocked with your PIN aren’t counted.</p>
    </div>
  @endif

  <div class="panel">
    <h2>Views per day</h2>
    <p class="note">Each bar is one day{{ array_sum(array_column($daily, 'views')) > 0 ? ' · busiest day: '.number_format($maxDay).' '.\Illuminate\Support\Str::plural('view', $maxDay) : '' }}. Tap a bar to see the exact count.</p>
    <div class="chart" data-chart>
      <svg viewBox="0 0 {{ $W }} {{ $H }}" role="img" aria-label="Views per day over the last {{ $days }} days, peak {{ $maxDay }}">
        @foreach ([0.5, 1] as $g)
          <line class="grid" x1="0" x2="{{ $W }}" y1="{{ $H - $H * $g }}" y2="{{ $H - $H * $g }}"/>
        @endforeach
        <line class="grid" x1="0" x2="{{ $W }}" y1="{{ $H }}" y2="{{ $H }}" style="stroke:#cfd5df"/>
        @php $i = 0; @endphp
        @foreach ($daily as $date => $d)
          @php
            $x = $i * ($bw + $gap);
            $h = $d['views'] > 0 ? max(3, $H * $d['views'] / $maxDay) : 2;
            $dt = \Carbon\CarbonImmutable::parse($date);
          @endphp
          <g tabindex="0" data-tip="{{ $dt->format('D, M j') }}: {{ $d['views'] }} {{ \Illuminate\Support\Str::plural('view', $d['views']) }} · {{ $d['clicks'] }} {{ \Illuminate\Support\Str::plural('click', $d['clicks']) }}">
            <rect class="hit" x="{{ $x }}" y="0" width="{{ $bw + $gap }}" height="{{ $H }}"/>
            <rect class="bar {{ $d['views'] ? '' : 'zero' }}" x="{{ $x }}" y="{{ $H - $h }}" width="{{ $bw }}" height="{{ $h }}" rx="{{ min(4, $bw / 2) }}"/>
          </g>
          @php $i++; @endphp
        @endforeach
      </svg>
      <div class="tip" role="status" aria-live="polite"></div>
    </div>
    @php $dates = array_keys($daily); @endphp
    <div class="xaxis"><span>{{ \Carbon\CarbonImmutable::parse($dates[0])->format('M j') }}</span><span>{{ \Carbon\CarbonImmutable::parse($dates[intdiv(count($dates), 2)])->format('M j') }}</span><span>Today</span></div>
    <details class="tbl">
      <summary>Show as table</summary>
      <table>
        <thead><tr><th>Day</th><th>Views</th><th>Clicks</th></tr></thead>
        <tbody>
          @foreach (array_reverse($daily, true) as $date => $d)
            <tr><td>{{ \Carbon\CarbonImmutable::parse($date)->format('D, M j') }}</td><td>{{ $d['views'] }}</td><td>{{ $d['clicks'] }}</td></tr>
          @endforeach
        </tbody>
      </table>
    </details>
  </div>

  <div class="grid2">
    <div class="panel">
      <h2>How people open your card</h2>
      <p class="note">Tapping your card, scanning its QR code, or opening a shared link.</p>
      @include('public.partials.insights-rank', ['rows' => $report['sources'], 'unit' => 'view'])
    </div>
    <div class="panel">
      <h2>Devices</h2>
      <p class="note">What visitors opened your card on.</p>
      @include('public.partials.insights-rank', ['rows' => $report['devices'], 'unit' => 'view'])
    </div>
  </div>

  <div class="grid2">
    <div class="panel">
      <h2>Most clicked</h2>
      <p class="note">The links and buttons people tapped on your card.</p>
      @if ($report['targets'] === [])
        <p class="empty">No clicks in this period yet.</p>
      @else
        <ul class="rank">
          @foreach ($report['targets'] as $row)
            <li>
              <span class="lbl">{{ $row['label'] }}@if ($row['kind'] !== 'link')<small>{{ $row['kindLabel'] }}</small>@endif</span>
              <span class="n">{{ number_format($row['count']) }}</span>
              <span class="track" aria-hidden="true"><span class="fill" style="width:{{ max(2, round($row['share'] * 100)) }}%"></span></span>
            </li>
          @endforeach
        </ul>
      @endif
    </div>
    <div class="panel">
      <h2>Busiest hours</h2>
      <p class="note">When your card gets opened, {{ str_replace('_', ' ', $report['timezone']) }} time.</p>
      <div class="chart" data-chart>
        @php $hb = 720 / 24; @endphp
        <svg viewBox="0 0 720 110" role="img" aria-label="Views by hour of day">
          <line class="grid" x1="0" x2="720" y1="110" y2="110" style="stroke:#cfd5df"/>
          @foreach ($report['hours'] as $hour => $n)
            @php $h = $n > 0 ? max(3, 110 * $n / $maxHour) : 2; @endphp
            <g tabindex="0" data-tip="{{ \Carbon\CarbonImmutable::createFromTime($hour)->format('ga') }}–{{ \Carbon\CarbonImmutable::createFromTime(($hour + 1) % 24)->format('ga') }}: {{ $n }} {{ \Illuminate\Support\Str::plural('view', $n) }}">
              <rect class="hit" x="{{ $hour * $hb }}" y="0" width="{{ $hb }}" height="110"/>
              <rect class="bar {{ $n ? '' : 'zero' }}" x="{{ $hour * $hb + 2 }}" y="{{ 110 - $h }}" width="{{ $hb - 4 }}" height="{{ $h }}" rx="4"/>
            </g>
          @endforeach
        </svg>
        <div class="tip" role="status" aria-live="polite"></div>
      </div>
      <div class="xaxis"><span>12am</span><span>6am</span><span>12pm</span><span>6pm</span><span>12am</span></div>
    </div>
  </div>

  <div class="grid2">
    <div class="panel">
      <h2>Countries</h2>
      <p class="note">Where your visitors were.</p>
      @include('public.partials.insights-rank', ['rows' => $report['countries'], 'unit' => 'view'])
    </div>
    <div class="panel">
      <h2>All time</h2>
      <p class="note">Since tracking started on this card.</p>
      <ul class="rank">
        <li><span class="lbl">Total views</span><span class="n">{{ number_format($report['allTime']) }}</span></li>
        <li><span class="lbl">QR scans this period</span><span class="n">{{ number_format($t[CardEvent::QR_SCAN]) }}</span></li>
        <li><span class="lbl">Last visit</span><span class="n">{{ $report['lastAt'] ? $report['lastAt']->diffForHumans() : '—' }}</span></li>
      </ul>
    </div>
  </div>

  @if ($walletUrl)
    <div class="panel wallet">
      <div>
        <h2>Your card in Apple Wallet</h2>
        <p class="note" style="margin:0">Visitors can add your card from your page. Add it to your own iPhone to show its QR anywhere.</p>
      </div>
      <a class="btn-wallet" href="{{ $walletUrl }}">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="15" rx="3"/><path d="M2 10h20M16 15h2"/></svg>
        Add to Apple Wallet
      </a>
    </div>
  @endif

  <p class="ins-foot">
    Counted: real visitors only. Automatic link previews (like when WhatsApp or Messenger loads a link preview) and your own visits while unlocked are left out.
    No names, IP addresses, or personal details are stored, and visitors can’t be followed from one day to the next.
    Days and hours are in {{ str_replace('_', ' ', $report['timezone']) }} time.
  </p>
</div>

<script>
  // Tooltips for both charts: mouse, touch, and keyboard focus. No library.
  document.querySelectorAll('[data-chart]').forEach(function (box) {
    var tip = box.querySelector('.tip'), cur = null;
    function show(g) {
      if (cur) cur.classList.remove('on');
      cur = g; g.classList.add('on');
      var r = box.getBoundingClientRect(), b = g.querySelector('.bar').getBoundingClientRect();
      tip.textContent = g.getAttribute('data-tip');
      tip.style.left = Math.min(Math.max(b.left + b.width / 2 - r.left, 80), r.width - 80) + 'px';
      tip.style.top = (b.top - r.top) + 'px';
      tip.classList.add('on');
    }
    function hide() { tip.classList.remove('on'); if (cur) cur.classList.remove('on'); cur = null; }
    box.addEventListener('pointermove', function (e) {
      if (e.pointerType !== 'mouse') return;
      var g = e.target.closest('g[data-tip]'); g ? show(g) : hide();
    });
    box.addEventListener('pointerleave', function (e) { if (e.pointerType === 'mouse') hide(); });
    box.addEventListener('click', function (e) {
      var g = e.target.closest('g[data-tip]'); g ? show(g) : hide();
    });
    box.addEventListener('focusin', function (e) {
      var g = e.target.closest('g[data-tip]'); if (g) show(g);
    });
    box.addEventListener('focusout', function () { hide(); });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('[data-chart]')) document.querySelectorAll('[data-chart] .tip.on').forEach(function (t) { t.classList.remove('on'); });
  });
</script>
@endsection
