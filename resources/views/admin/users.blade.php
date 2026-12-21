@extends('layouts.admin')
@section('title','Users')
@section('body')

@php
  $U = \App\Http\Controllers\Admin\UsersController::class;
  $s = $summary;
  $days = $trend['days'];
  $maxViews = max(1, ...array_column($days, 'views'));
  $claimRate = $s['issued'] > 0 ? round($s['issuedClaimed'] / $s['issued'] * 100) : null;
  $deviceLabels = \App\Services\CardInsightsReport::DEVICE_LABELS;
  $deviceTotal = max(1, array_sum($trend['devices']));
  $modeTotal = max(1, array_sum($modes));
  $local = fn ($at) => $at ? \Carbon\CarbonImmutable::parse($at, 'UTC')->setTimezone($timezone) : null;
@endphp

<div class="page-head">
  <h1>Users</h1>
  <p>A user is anyone who has set up a card with their own PIN. There are no accounts, so each card is one user.
     <strong>Active</strong> means the owner signed in with their PIN, or someone visited their card, in the last 30 days.</p>
</div>

<div class="stats">
  <div class="stat"><div class="n">{{ number_format($s['users']) }}</div><div class="l">Users</div></div>
  <div class="stat stat-hi"><div class="n">{{ number_format($s['active7']) }}</div><div class="l">Active this week</div></div>
  <div class="stat"><div class="n">{{ number_format($s['active30']) }}</div><div class="l">Active in 30 days</div></div>
  <div class="stat"><div class="n">{{ number_format($s['signedIn7']) }}</div><div class="l">Owners signed in this week</div></div>
  <div class="stat"><div class="n">{{ number_format($s['new7']) }}<span class="sub"> / {{ number_format($s['new30']) }}</span></div><div class="l">New this week / 30 days</div></div>
</div>

<div class="stats">
  <div class="stat"><div class="n">{{ number_format($s['views30']) }}</div><div class="l">Card visits (30 days)</div></div>
  <div class="stat"><div class="n">{{ number_format($trend['visitors']) }}</div><div class="l">Daily visitors, added up</div></div>
  <div class="stat"><div class="n">{{ number_format($s['clicks30']) }}</div><div class="l">Link clicks (30 days)</div></div>
  <div class="stat"><div class="n">{{ number_format($s['saves30']) }}</div><div class="l">Contacts saved (30 days)</div></div>
  <div class="stat"><div class="n">{{ $claimRate === null ? '—' : $claimRate.'%' }}</div><div class="l">Printed cards set up ({{ $s['issuedClaimed'] }} of {{ $s['issued'] }})</div></div>
</div>

<div class="ua-grid">
  <div class="panel ua-trend">
    <div class="row" style="justify-content:space-between;margin-bottom:6px">
      <h2 style="margin:0">Last 30 days</h2>
      <span class="ua-key small muted">
        <span><i class="k-views"></i>Card visits</span>
        <span><i class="k-new"></i>New users</span>
      </span>
    </div>
    <div class="ua-chart" role="img"
         aria-label="Card visits per day for the last 30 days, peaking at {{ $maxViews }} in one day">
      @foreach ($days as $day => $d)
        @php $date = \Carbon\CarbonImmutable::parse($day); @endphp
        <div class="ua-col" title="{{ $date->format('D j M') }}: {{ $d['views'] }} visits, {{ $d['active'] }} cards with visitors, {{ $d['new'] }} new users">
          <div class="ua-bars">
            <span class="b-views" style="height:{{ $d['views'] / $maxViews * 100 }}%"></span>
          </div>
          <span @class(['ua-new', 'on' => $d['new'] > 0])>{{ $d['new'] > 0 ? '+'.$d['new'] : '' }}</span>
          <span class="ua-day">{{ ($loop->count - 1 - $loop->index) % 7 === 0 ? $date->format('j M') : '' }}</span>
        </div>
      @endforeach
    </div>
    <p class="small muted" style="margin:10px 0 0">
      Tallest bar = {{ $maxViews }} visits. Point at a day to see how many cards had visitors.
      Times are {{ $timezone }}.
      @if ($trackingSince)
        Visits are recorded since {{ $trackingSince->format('j M Y') }}.
      @else
        No visits recorded yet.
      @endif
      Robots and the owner's own visits are not counted.
    </p>
  </div>

  <div class="panel">
    <h2>Card types</h2>
    @forelse ($modes as $label => $n)
      <div class="ua-meter"><span class="ml">{{ $label }}</span><span class="mv">{{ $n }}</span>
        <span class="mbar"><span style="width:{{ $n / $modeTotal * 100 }}%"></span></span></div>
    @empty
      <p class="small muted">No users yet.</p>
    @endforelse

    <h2 style="margin-top:18px">Visitor devices</h2>
    @forelse ($trend['devices'] as $device => $n)
      <div class="ua-meter"><span class="ml">{{ $deviceLabels[$device] ?? ucfirst($device) }}</span><span class="mv">{{ round($n / $deviceTotal * 100) }}%</span>
        <span class="mbar"><span style="width:{{ $n / $deviceTotal * 100 }}%"></span></span></div>
    @empty
      <p class="small muted">No visits in the last 30 days.</p>
    @endforelse

    <p class="small muted" style="margin:14px 0 0">
      {{ $s['ownAdded'] }} {{ \Illuminate\Support\Str::plural('user', $s['ownAdded']) }} added their own card;
      {{ $s['users'] - $s['ownAdded'] }} set up a printed card.
    </p>
  </div>
</div>

<div class="panel">
  <div class="row" style="justify-content:space-between;margin-bottom:14px">
    <h2 style="margin:0">All users</h2>
    <form method="GET" action="{{ route('admin.users') }}" class="row row-tight">
      <select name="filter" aria-label="Filter users">
        @foreach ($U::FILTERS as $value => $label)
          <option value="{{ $value }}" @selected($filter === $value)>{{ $label }}</option>
        @endforeach
      </select>
      <select name="sort" aria-label="Sort users">
        @foreach ($U::SORTS as $value => $label)
          <option value="{{ $value }}" @selected($sort === $value)>{{ $label }}</option>
        @endforeach
      </select>
      <button class="btn btn-sm" type="submit">Apply</button>
      @if ($filter !== 'all' || $sort !== 'recent')<a class="btn btn-sm btn-ghost" href="{{ route('admin.users') }}">Reset</a>@endif
    </form>
  </div>

  <div class="tablewrap">
  <table>
    <thead><tr>
      <th>User</th><th>Status</th><th>Card type</th><th>Owner signed in</th><th>Last visitor</th><th>Visits (30d)</th><th>Joined</th><th></th>
    </tr></thead>
    <tbody>
    @forelse ($users as $card)
      @php
        $name = $card->profile?->display_name
          ?: ($card->contactProfile?->displayName() ?: ($card->card_name ?: null));
        $signedIn = $card->last_owner_activity_at;
        $visit = $local($card->last_visit_at);
        $latest = collect([$signedIn, $visit])->filter()->max();
        [$badge, $state] = match (true) {
          $latest !== null && $latest->greaterThanOrEqualTo($week)  => ['b-ok', 'Active this week'],
          $latest !== null && $latest->greaterThanOrEqualTo($month) => ['b-info', 'Active this month'],
          default => ['b-off', 'Inactive'],
        };
      @endphp
      <tr>
        <td data-label="User">
          <strong>{{ $name ?? 'No name yet' }}</strong>
          <div class="small muted">{{ $card->card_number }} &middot; {{ $card->isOwnerAdded() ? 'Own card' : 'Printed card' }}</div>
        </td>
        <td data-label="Status"><span class="badge {{ $badge }}">{{ $state }}</span></td>
        <td data-label="Card type">{{ $card->nfcMode()->label() }}</td>
        <td data-label="Owner signed in" class="small">
          @if ($signedIn)<span title="{{ $signedIn->setTimezone($timezone)->format('j M Y, g:i a') }}">{{ $signedIn->diffForHumans() }}</span>@else<span class="muted">Never</span>@endif
        </td>
        <td data-label="Last visitor" class="small">
          @if ($visit)<span title="{{ $visit->format('j M Y, g:i a') }}">{{ $visit->diffForHumans() }}</span>@else<span class="muted">No visits yet</span>@endif
        </td>
        <td data-label="Visits (30d)"><span class="mono">{{ (int) $card->views_30 }}</span></td>
        <td data-label="Joined" class="muted small">{{ $card->pin_personalized_at->setTimezone($timezone)->format('Y-m-d') }}</td>
        <td><a class="btn btn-sm" href="{{ route('admin.cards.show', $card->public_id) }}">View card</a></td>
      </tr>
    @empty
      <tr><td colspan="8" class="muted" style="padding:28px;text-align:center">
        {{ $filter === 'all' ? 'No one has set up a card yet.' : 'No users match this filter.' }}
      </td></tr>
    @endforelse
    </tbody>
  </table>
  </div>

  <div class="pager">{{ $users->links() }}</div>
  <p class="small muted" style="margin:12px 0 0">
    "Owner signed in" is when the owner last unlocked their card with its PIN. For cards set up before 21 Dec 2026
    it starts from when they set their PIN or last saved their profile.
  </p>
</div>

<style>
.stat-hi{border-color:var(--ok-line);background:var(--ok-soft)}
.stat .sub{font-size:.6em;color:var(--muted);font-weight:600}
.ua-grid{display:grid;gap:18px;grid-template-columns:minmax(0,2fr) minmax(240px,1fr);margin-bottom:18px}
.ua-grid .panel{margin-bottom:0}
@media (max-width:980px){.ua-grid{grid-template-columns:1fr}}
.ua-key{display:flex;gap:14px;flex-wrap:wrap}
.ua-key i{display:inline-block;width:10px;height:10px;border-radius:2px;margin-right:6px;vertical-align:-1px}
.k-views,.b-views{background:var(--accent)}
.k-new{background:var(--ok)}
.ua-chart{display:grid;grid-template-columns:repeat(30,minmax(0,1fr));gap:3px;align-items:end;margin-top:14px}
.ua-col{display:flex;flex-direction:column;align-items:center;min-width:0}
.ua-bars{display:flex;align-items:flex-end;height:150px;width:100%;border-bottom:1px solid var(--line-strong)}
.ua-bars span{flex:1;min-height:0;border-radius:2px 2px 0 0}
.ua-col:hover .ua-bars{background:var(--surface-sunken)}
.ua-new{font-size:.68rem;height:16px;line-height:16px;color:var(--ok-ink);font-weight:700}
.ua-day{font-size:.66rem;color:var(--muted);white-space:nowrap;height:14px}
.ua-meter{display:grid;grid-template-columns:1fr auto;gap:4px 10px;margin:10px 0;font-size:.88rem}
.ua-meter .mv{font-variant-numeric:tabular-nums;font-weight:600}
.ua-meter .mbar{grid-column:1/-1;height:6px;border-radius:3px;background:var(--surface-sunken);overflow:hidden}
.ua-meter .mbar span{display:block;height:100%;background:var(--accent);border-radius:3px}
</style>
@endsection
