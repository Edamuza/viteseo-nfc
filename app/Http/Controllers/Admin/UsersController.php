<?php

namespace App\Http\Controllers\Admin;

use App\Enums\NfcMode;
use App\Http\Controllers\Controller;
use App\Models\Card;
use App\Models\CardEvent;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

/**
 * Who uses the platform, and how much.
 *
 * There are no customer accounts, so the words on this page mean:
 *
 * - User: a card whose owner has set their own PIN (pin_personalized_at).
 *   Until then it is a printed card nobody has claimed yet.
 * - Signed in: the owner unlocked the card with its PIN (CardOwnerGate). Values
 *   from before 2026-12-21 are backfilled from the PIN or last profile save.
 * - Visitors: people who opened the card's page. CardInsights already skips
 *   robots and the owner. The visitor hash is per card and changes every day,
 *   so "visitors" is a sum of each card's daily unique visitors, never a count
 *   of distinct people across days.
 *
 * Days are bucketed in PHP in the insights timezone, not with SQL date
 * functions, so the same code runs on SQLite in tests and in production.
 */
class UsersController extends Controller
{
    public const FILTERS = [
        'all'      => 'All users',
        'active'   => 'Active (last 30 days)',
        'inactive' => 'Inactive (30+ days)',
    ];

    public const SORTS = [
        'recent'  => 'Recent activity',
        'views'   => 'Most visits (30 days)',
        'newest'  => 'Newest users',
    ];

    private const WINDOW_DAYS = 30;

    private const LAST_VISIT = '(select max(created_at) from card_events where card_events.card_id = cards.id)';

    public function index(Request $request): mixed
    {
        $tz = (string) config('nfc.insights_timezone', 'Asia/Manila');
        $now = CarbonImmutable::now($tz);
        $start = $now->subDays(self::WINDOW_DAYS - 1)->startOfDay();
        $week = $now->subDays(7);
        $month = $now->subDays(self::WINDOW_DAYS);

        $filter = (string) $request->query('filter', 'all');
        if (! array_key_exists($filter, self::FILTERS)) {
            $filter = 'all';
        }
        $sort = (string) $request->query('sort', 'recent');
        if (! array_key_exists($sort, self::SORTS)) {
            $sort = 'recent';
        }

        $users = $this->usersQuery($month)
            ->with([
                'profile:id,card_id,display_name',
                'contactProfile:id,card_id,first_name,middle_name,last_name,suffix',
            ]);

        match ($filter) {
            'active'   => $users->where(fn (Builder $q) => $this->activeSince($q, $month)),
            'inactive' => $users->whereNot(fn (Builder $q) => $this->activeSince($q, $month)),
            default    => null,
        };

        match ($sort) {
            'views'  => $users->orderByDesc('views_30')->orderByDesc('cards.id'),
            'newest' => $users->orderByDesc('pin_personalized_at')->orderByDesc('cards.id'),
            // Owner sign-in and the latest visit both count as activity; the
            // later of the two is computed in SQL with CASE, which both SQLite
            // and MySQL understand (greatest() is MySQL-only). The subquery is
            // spelled out rather than using the last_visit_at alias: MySQL
            // does not resolve a select alias inside an ORDER BY expression.
            default  => $users->orderByRaw(
                'case when coalesce('.self::LAST_VISIT.", '') > coalesce(cards.last_owner_activity_at, '')"
                .' then '.self::LAST_VISIT.' else cards.last_owner_activity_at end desc'
            )->orderByDesc('cards.id'),
        };

        return response()->view('admin.users', [
            'users'   => $users->paginate(25)->withQueryString(),
            'filter'  => $filter,
            'sort'    => $sort,
            'summary' => $this->summary($week, $month),
            'trend'   => $this->trend($start, $now, $tz),
            'modes'   => $this->modes(),
            'week'    => $week,
            'month'   => $month,
            'trackingSince' => ($first = CardEvent::query()->min('created_at'))
                ? CarbonImmutable::parse($first, 'UTC')->setTimezone($tz)
                : null,
            'timezone' => $tz,
        ])->header('Cache-Control', 'no-store, private, no-cache, must-revalidate, max-age=0');
    }

    /** Claimed cards, each with its latest visit and 30-day visit count. */
    private function usersQuery(CarbonImmutable $month): Builder
    {
        return Card::query()
            ->whereNotNull('pin_personalized_at')
            ->select([
                'cards.id', 'cards.card_number', 'cards.public_id', 'cards.source', 'cards.card_name',
                'cards.nfc_mode', 'cards.pin_personalized_at', 'cards.last_owner_activity_at',
            ])
            ->selectSub(
                CardEvent::query()->selectRaw('max(created_at)')->whereColumn('card_events.card_id', 'cards.id'),
                'last_visit_at'
            )
            ->selectSub(
                CardEvent::query()->selectRaw('count(*)')
                    ->whereColumn('card_events.card_id', 'cards.id')
                    ->where('type', CardEvent::VIEW)
                    ->where('created_at', '>=', $month->utc()),
                'views_30'
            );
    }

    private function activeSince(Builder $q, CarbonImmutable $since): void
    {
        $q->where('last_owner_activity_at', '>=', $since->utc())
          ->orWhereExists(fn ($e) => $e->selectRaw('1')->from('card_events')
              ->whereColumn('card_events.card_id', 'cards.id')
              ->where('card_events.created_at', '>=', $since->utc()));
    }

    /** @return array<string, int> */
    private function summary(CarbonImmutable $week, CarbonImmutable $month): array
    {
        $claimed = fn () => Card::query()->whereNotNull('pin_personalized_at');

        $active = fn (CarbonImmutable $since) => $claimed()
            ->where(fn (Builder $q) => $this->activeSince($q, $since))
            ->count();

        $events = CardEvent::query()
            ->where('created_at', '>=', $month->utc())
            ->selectRaw('type, count(*) as n')
            ->groupBy('type')
            ->pluck('n', 'type');

        $issued = Card::query()->where('source', 'issued')->count();
        $issuedClaimed = $claimed()->where('source', 'issued')->count();

        return [
            'users'          => $claimed()->count(),
            'active7'        => $active($week),
            'active30'       => $active($month),
            'signedIn7'      => $claimed()->where('last_owner_activity_at', '>=', $week->utc())->count(),
            'new7'           => $claimed()->where('pin_personalized_at', '>=', $week->utc())->count(),
            'new30'          => $claimed()->where('pin_personalized_at', '>=', $month->utc())->count(),
            'ownAdded'       => $claimed()->where('source', 'own')->count(),
            'issued'         => $issued,
            'issuedClaimed'  => $issuedClaimed,
            'views30'        => (int) ($events[CardEvent::VIEW] ?? 0),
            'scans30'        => (int) ($events[CardEvent::QR_SCAN] ?? 0),
            'clicks30'       => (int) ($events[CardEvent::CLICK] ?? 0),
            'saves30'        => (int) ($events[CardEvent::CONTACT_SAVE] ?? 0) + (int) ($events[CardEvent::WALLET_ADD] ?? 0),
        ];
    }

    /**
     * Per day for the last 30 days: new users, cards that had visitors, visits.
     *
     * @return array{days: array<string, array{new: int, active: int, views: int}>, visitors: int, devices: array<string, int>}
     */
    private function trend(CarbonImmutable $start, CarbonImmutable $now, string $tz): array
    {
        $days = [];
        for ($d = $start; $d <= $now; $d = $d->addDay()) {
            $days[$d->toDateString()] = ['new' => 0, 'active' => 0, 'views' => 0];
        }

        $local = fn ($at) => CarbonImmutable::parse($at, 'UTC')->setTimezone($tz)->toDateString();

        Card::query()->toBase()
            ->whereNotNull('pin_personalized_at')
            ->where('pin_personalized_at', '>=', $start->utc())
            ->pluck('pin_personalized_at')
            ->each(function ($at) use (&$days, $local) {
                $day = $local($at);
                if (isset($days[$day])) {
                    $days[$day]['new']++;
                }
            });

        $activeCards = $visitors = $devices = [];
        $rows = CardEvent::query()->toBase()
            ->select(['id', 'card_id', 'type', 'device', 'visitor', 'created_at'])
            ->where('created_at', '>=', $start->utc())
            ->lazyById(2000);

        foreach ($rows as $row) {
            $day = $local($row->created_at);
            if (! isset($days[$day])) {
                continue;
            }
            $activeCards[$day.'|'.$row->card_id] = true;
            if ($row->type === CardEvent::VIEW) {
                $days[$day]['views']++;
                $visitors[$day.'|'.$row->card_id.'|'.$row->visitor] = true;
                $device = $row->device ?: 'other';
                $devices[$device] = ($devices[$device] ?? 0) + 1;
            }
        }

        foreach (array_keys($activeCards) as $key) {
            $days[strstr($key, '|', true)]['active']++;
        }
        arsort($devices);

        return ['days' => $days, 'visitors' => count($visitors), 'devices' => $devices];
    }

    /** @return array<string, int> mode label => users */
    private function modes(): array
    {
        $counts = Card::query()
            ->whereNotNull('pin_personalized_at')
            ->selectRaw('nfc_mode, count(*) as n')
            ->groupBy('nfc_mode')
            ->pluck('n', 'nfc_mode');

        $out = [];
        foreach (NfcMode::cases() as $mode) {
            $n = (int) ($counts[$mode->value] ?? 0);
            if ($mode === NfcMode::Links) {
                $n += (int) ($counts[''] ?? 0);
            }
            if ($n > 0) {
                $out[$mode->label()] = $n;
            }
        }
        arsort($out);

        return $out;
    }
}
