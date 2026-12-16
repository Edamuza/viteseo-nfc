<?php

namespace App\Services;

use App\Models\Card;
use App\Models\CardEvent;
use Carbon\CarbonImmutable;

/**
 * Turns a card's recorded events into what the Insights page shows.
 *
 * Days and hours are the owner's local time (config nfc.insights_timezone),
 * not the server's UTC: a tap at 8am in Manila belongs to that morning, not to
 * midnight the day before. Grouping happens here in PHP rather than in SQL so
 * the same code reads MySQL in production and SQLite in tests; a single card's
 * events over 90 days is a small, streamed read.
 */
class CardInsightsReport
{
    public const RANGES = [7, 30, 90];

    public const DEFAULT_RANGE = 30;

    public const SOURCE_LABELS = [
        'tap'    => 'NFC tap or direct',
        'qr'     => 'QR scan',
        'link'   => 'Link from another site',
        'wallet' => 'Apple Wallet pass',
        'home'   => 'Home Screen icon',
    ];

    public const DEVICE_LABELS = [
        'ios'     => 'iPhone & iPad',
        'android' => 'Android',
        'desktop' => 'Computer',
        'other'   => 'Other',
    ];

    public const KIND_LABELS = [
        'link'    => 'Link',
        'cta'     => 'Main button',
        'call'    => 'Call',
        'email'   => 'Email',
        'welcome' => 'Welcome button',
    ];

    public static function range(mixed $requested): int
    {
        return in_array((int) $requested, self::RANGES, true) ? (int) $requested : self::DEFAULT_RANGE;
    }

    /** @return array<string, mixed> */
    public function build(Card $card, int $days, ?string $timezone = null): array
    {
        $tz = $timezone ?: (string) config('nfc.insights_timezone', 'Asia/Manila');
        $now = CarbonImmutable::now($tz);
        $start = $now->startOfDay()->subDays($days - 1);
        $prevStart = $start->subDays($days);

        $daily = [];
        for ($d = $start; $d <= $now; $d = $d->addDay()) {
            $daily[$d->toDateString()] = ['views' => 0, 'clicks' => 0];
        }

        $totals = array_fill_keys([
            CardEvent::VIEW, CardEvent::QR_SCAN, CardEvent::CLICK, CardEvent::CONTACT_SAVE, CardEvent::WALLET_ADD,
        ], 0);
        $hours = array_fill(0, 24, 0);
        $sources = $devices = $countries = $targets = $uniqueDays = [];

        $rows = CardEvent::query()
            ->toBase()
            ->select(['id', 'type', 'source', 'device', 'country', 'target_kind', 'target_label', 'visitor', 'created_at'])
            ->where('card_id', $card->id)
            ->where('created_at', '>=', $start->utc())
            ->lazyById(1000);

        foreach ($rows as $row) {
            $at = CarbonImmutable::parse($row->created_at, 'UTC')->setTimezone($tz);
            $day = $at->toDateString();
            $totals[$row->type] = ($totals[$row->type] ?? 0) + 1;

            if ($row->type === CardEvent::VIEW) {
                if (isset($daily[$day])) {
                    $daily[$day]['views']++;
                }
                $hours[(int) $at->format('G')]++;
                $uniqueDays[$day.'|'.$row->visitor] = true;
                $this->bump($sources, $row->source ?: 'tap');
                $this->bump($devices, $row->device ?: 'other');
                if ($row->country) {
                    $this->bump($countries, $row->country);
                }
            } elseif ($row->type === CardEvent::CLICK) {
                if (isset($daily[$day])) {
                    $daily[$day]['clicks']++;
                }
                $this->bump($targets, ($row->target_kind ?: 'link').'|'.$row->target_label);
            }
        }

        $previous = CardEvent::query()
            ->where('card_id', $card->id)
            ->where('created_at', '>=', $prevStart->utc())
            ->where('created_at', '<', $start->utc())
            ->selectRaw('type, count(*) as n')
            ->groupBy('type')
            ->pluck('n', 'type')
            ->map(fn ($n) => (int) $n)
            ->all();

        $views = $totals[CardEvent::VIEW];
        $clicks = $totals[CardEvent::CLICK];
        $last = CardEvent::query()->where('card_id', $card->id)->max('created_at');

        return [
            'days'      => $days,
            'timezone'  => $tz,
            'from'      => $start,
            'to'        => $now,
            'totals'    => $totals,
            'previous'  => $previous,
            'uniques'   => count($uniqueDays),
            'clickRate' => $views > 0 ? $clicks / $views : null,
            'allTime'   => CardEvent::query()->where('card_id', $card->id)->where('type', CardEvent::VIEW)->count(),
            'lastAt'    => $last ? CarbonImmutable::parse($last, 'UTC')->setTimezone($tz) : null,
            'daily'     => $daily,
            'hours'     => $hours,
            'sources'   => $this->rank($sources, self::SOURCE_LABELS),
            'devices'   => $this->rank($devices, self::DEVICE_LABELS),
            'countries' => $this->rank($countries, null, 6),
            'targets'   => $this->targets($targets),
        ];
    }

    /**
     * Percentage change against the period of the same length just before.
     * Null when there is nothing to compare with, so the page says "new"
     * rather than printing a meaningless +100% or an infinite one.
     */
    public static function change(int $now, int $before): ?float
    {
        return $before > 0 ? ($now - $before) / $before : null;
    }

    /** @param array<string, int> $bucket */
    private function bump(array &$bucket, string $key): void
    {
        $bucket[$key] = ($bucket[$key] ?? 0) + 1;
    }

    /**
     * @param  array<string, int>  $counts
     * @param  array<string, string>|null  $labels
     * @return list<array{key: string, label: string, count: int, share: float}>
     */
    private function rank(array $counts, ?array $labels, int $limit = 10): array
    {
        arsort($counts);
        $sum = array_sum($counts) ?: 1;
        $out = [];

        foreach (array_slice($counts, 0, $limit, true) as $key => $count) {
            $out[] = [
                'key'   => (string) $key,
                'label' => $labels[$key] ?? ($labels === null ? $this->countryName((string) $key) : (string) $key),
                'count' => $count,
                'share' => $count / $sum,
            ];
        }

        return $out;
    }

    /**
     * @param  array<string, int>  $counts
     * @return list<array{kind: string, kindLabel: string, label: string, count: int, share: float}>
     */
    private function targets(array $counts): array
    {
        arsort($counts);
        $max = max($counts ?: [1]);
        $out = [];

        foreach (array_slice($counts, 0, 8, true) as $key => $count) {
            [$kind, $label] = explode('|', (string) $key, 2) + [1 => ''];
            $out[] = [
                'kind'      => $kind,
                'kindLabel' => self::KIND_LABELS[$kind] ?? 'Link',
                'label'     => $label !== '' ? $label : (self::KIND_LABELS[$kind] ?? 'Link'),
                'count'     => $count,
                'share'     => $count / $max,
            ];
        }

        return $out;
    }

    private function countryName(string $code): string
    {
        if (class_exists(\Locale::class)) {
            $name = \Locale::getDisplayRegion('en_'.$code, 'en');

            if ($name !== '' && $name !== $code) {
                return $name;
            }
        }

        return $code;
    }
}
