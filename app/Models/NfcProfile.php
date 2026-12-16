<?php

namespace App\Models;

use App\Enums\ProfileTheme;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class NfcProfile extends Model
{
    use HasFactory;

    /** The page background when no colour has been derived from an avatar. */
    /** The platform's dark surface, for a card with no photo to take a colour from. */
    public const DEFAULT_BRAND_COLOR = '#141414';

    /**
     * Explicit allow-list. card_id, avatar_path, cover_path and the colour
     * columns are deliberately absent: the first would let request data
     * re-point a profile at another card, the two file columns would let it
     * name a file, and every colour is interpolated into CSS, so each is set
     * one at a time with forceFill() after its hex format is checked -
     * brand_color and cover_color from the photos, custom_color and
     * color_source from the owner's validated choice.
     */
    protected $fillable = [
        'display_name', 'headline', 'username', 'location', 'tagline',
        'phone', 'email',
        'cta_label', 'cta_url',
        'welcome_eyebrow', 'welcome_heading', 'welcome_body',
        'welcome_cta_label', 'welcome_cta_url',
        'theme',
    ];

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }

    /**
     * The style this profile renders in, always a valid theme.
     *
     * Resolved through ProfileTheme::fromValue() so an empty column, or a theme
     * retired in a later version, falls back to the default rather than letting
     * an invalid value reach the view — the read-side backstop brandColor() has.
     */
    public function theme(): ProfileTheme
    {
        return ProfileTheme::fromValue($this->theme);
    }

    /**
     * Is there enough here to show a visitor?
     *
     * A profile page with no name has nothing to be a page about — the headline
     * heads nothing and the avatar fallback has no initials to draw. This gates
     * Profile mode the way NfcContactProfile::hasName() gates Contact mode.
     */
    public function isMeaningful(): bool
    {
        return trim((string) $this->display_name) !== '';
    }

    /**
     * SQL twin of isMeaningful().
     *
     * test_the_meaningful_scope_agrees_with_is_meaningful is what keeps the two
     * from drifting. `trim(coalesce(...))` mirrors the PHP `trim((string) ...)`:
     * coalesce collapses NULL to '' first, because `NULL != ''` is UNKNOWN in
     * SQL rather than true, which would drop every unset row.
     *
     * One known limit, shared with NfcContactProfile::scopeMeaningful(): SQL
     * trim() removes spaces while PHP trim() also removes tabs and newlines, so
     * a name of "\t" would differ. It is unreachable today because every write
     * path strips control characters first.
     */
    public function scopeMeaningful(Builder $query): Builder
    {
        return $query->whereRaw("trim(coalesce(display_name, '')) != ''");
    }

    /**
     * The owner's button beside Share, or null.
     *
     * Null unless both halves are there AND the link leads somewhere: a
     * button with no text is a blank block, and one whose URL safeHref had to
     * defuse would open a second copy of this page. Every write path already
     * validates the URL; this is the read-side backstop the links have too.
     *
     * @return array{label: string, href: string}|null
     */
    public function cta(): ?array
    {
        $label = trim((string) $this->cta_label);
        $url = trim((string) $this->cta_url);
        $href = $url === '' ? '#' : \App\Services\LinkPlatform::safeHref($url);

        return $label !== '' && $href !== '#' ? ['label' => $label, 'href' => $href] : null;
    }

    /** "UP" for the avatar placeholder — first and last word, at most two letters. */
    public function initials(): string
    {
        $words = preg_split('/\s+/', trim((string) $this->display_name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if ($words === []) {
            return '';
        }

        $letters = count($words) === 1
            ? [$words[0]]
            : [$words[0], $words[count($words) - 1]];

        return mb_strtoupper(implode('', array_map(fn (string $w) => mb_substr($w, 0, 1), $letters)));
    }

    public const SOURCE_PHOTO = 'photo';

    public const SOURCE_COVER = 'cover';

    public const SOURCE_CUSTOM = 'custom';

    /** The only shape a colour may have before it reaches CSS. */
    public const HEX_PATTERN = '/^#[0-9a-fA-F]{6}$/';

    /**
     * Every colour DominantColor can return is darker than this (its brightest
     * is about 0.106), so the bands below never change a photo-coloured card.
     */
    private const DEEP_LUMINANCE = 0.11;

    /** Above this, white panels and white buttons need an edge to show. */
    private const PALE_LUMINANCE = 0.6;

    /** Where the page colour comes from: photo (the default), cover or custom. */
    public function colorSource(): string
    {
        return match ($this->color_source) {
            self::SOURCE_COVER, self::SOURCE_CUSTOM => $this->color_source,
            default => self::SOURCE_PHOTO,
        };
    }

    /** The colour taken from the profile photo, or the platform default. */
    public function photoColor(): string
    {
        return self::hexOrNull($this->brand_color) ?? self::DEFAULT_BRAND_COLOR;
    }

    /** The colour taken from the cover photo, when there is one. */
    public function coverColor(): ?string
    {
        return $this->cover_path ? self::hexOrNull($this->cover_color) : null;
    }

    /** The owner's own pick, kept even while another source is in use. */
    public function customColor(): ?string
    {
        return self::hexOrNull($this->custom_color);
    }

    /**
     * The page background. Always a valid hex colour, because it is
     * interpolated into a style attribute.
     *
     * Resolves the owner's chosen source. A source with nothing behind it - a
     * cover that was removed, a custom colour never set - falls back to the
     * photo colour, so the page never renders without one. A stored value that
     * is not a hex colour is treated as absent rather than trusted.
     */
    public function brandColor(): string
    {
        return match ($this->colorSource()) {
            self::SOURCE_CUSTOM => $this->customColor() ?? $this->photoColor(),
            self::SOURCE_COVER => $this->coverColor() ?? $this->photoColor(),
            default => $this->photoColor(),
        };
    }

    /**
     * How text and panels must look on the page colour.
     *
     * Photo colours are always deep, and get exactly the light inks every
     * card has always had. A colour the owner picks can be anything, so above
     * that band the ink is whichever of white or black reads better on it,
     * and `light` switches the glass panels to their light variant.
     *
     * @return array{tone: 'deep'|'mid'|'light', light: bool, pale: bool, ink: string, inkDim: string}
     */
    public function brandTone(): array
    {
        return self::toneFor($this->brandColor());
    }

    /** @return array{tone: 'deep'|'mid'|'light', light: bool, pale: bool, ink: string, inkDim: string} */
    public static function toneFor(string $hex): array
    {
        $luminance = self::luminance($hex);

        if ($luminance <= self::DEEP_LUMINANCE) {
            return ['tone' => 'deep', 'light' => false, 'pale' => false, 'ink' => '#e8f1ec', 'inkDim' => '#a9c2b6'];
        }

        // WCAG contrast against pure white and near-black; the better one wins.
        $onWhite = 1.05 / ($luminance + 0.05);
        $onBlack = ($luminance + 0.05) / (self::luminance('#0a0a0a') + 0.05);

        // Secondary text is only softened where there is contrast to spare:
        // on a mid colour even the full ink is near the 4.5:1 floor, so
        // softening it would drop it below.
        return $onWhite >= $onBlack
            ? ['tone' => 'mid', 'light' => true, 'pale' => false, 'ink' => '#ffffff', 'inkDim' => $onWhite >= 7 ? 'rgba(255,255,255,.82)' : '#ffffff']
            : ['tone' => 'light', 'light' => true, 'pale' => $luminance > self::PALE_LUMINANCE, 'ink' => '#0a0a0a', 'inkDim' => $onBlack >= 9 ? 'rgba(10,10,10,.7)' : '#0a0a0a'];
    }

    /** WCAG relative luminance of a #rrggbb colour. */
    public static function luminance(string $hex): float
    {
        [$red, $green, $blue] = sscanf(self::hexOrNull($hex) ?? self::DEFAULT_BRAND_COLOR, '#%02x%02x%02x');
        $linear = static function (int $channel): float {
            $value = $channel / 255;

            return $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        };

        return 0.2126 * $linear($red) + 0.7152 * $linear($green) + 0.0722 * $linear($blue);
    }

    public static function hexOrNull(mixed $value): ?string
    {
        return is_string($value) && preg_match(self::HEX_PATTERN, $value) === 1 ? strtolower($value) : null;
    }

    /** The same colour at low alpha, for the cover band. */
    public function brandColorSoftRgba(): string
    {
        [$r, $g, $b] = sscanf($this->brandColor(), '#%02x%02x%02x');

        return sprintf('rgba(%d,%d,%d,.34)', $r, $g, $b);
    }
}
