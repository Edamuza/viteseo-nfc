<?php

namespace App\Enums;

/**
 * The visual style a Profile page is rendered in.
 *
 * A theme changes only how a Profile card looks, never its data: both themes
 * read the exact same profile, links and site pages, so an owner can switch
 * between them and lose nothing. The physical tag and the permanent NFC URL
 * are untouched - this is the same relationship Profile mode itself has with
 * the tag (see NfcMode).
 *
 * The stored column is a plain string. NfcProfile::theme() resolves it through
 * fromValue() so an unknown or empty value falls back to Classic rather than
 * throwing when it reaches the view - the same defensive stance brandColor()
 * takes with a stored colour.
 */
enum ProfileTheme: string
{
    case Classic     = 'classic';
    case LiquidGlass = 'liquid-glass';

    /** The style an owner sees no page without, so it is always the default. */
    public const DEFAULT = self::Classic;

    /**
     * The Blade view that renders this theme.
     *
     * Every theme's view takes the identical data the NfcController passes for
     * Profile mode (card, profile, links, sitePages, cardQrSvg, shareMailto),
     * which is what lets the controller pick a view by theme alone.
     */
    public function view(): string
    {
        return match ($this) {
            self::Classic     => 'public.nfc-profile',
            self::LiquidGlass => 'public.nfc-profile-liquid-glass',
        };
    }

    /**
     * The name a card owner sees in the style picker.
     *
     * Plain nouns in the house vocabulary, like NfcMode::label(): no "skin",
     * no "template", nothing an owner who has never built a page has to decode.
     */
    public function label(): string
    {
        return match ($this) {
            self::Classic     => 'Classic',
            self::LiquidGlass => 'Liquid Glass',
        };
    }

    /** What the style looks like, in as few words as possible, beside its name. */
    public function description(): string
    {
        return match ($this) {
            self::Classic     => 'Clean cards on your own colour.',
            self::LiquidGlass => 'Frosted glass over soft light.',
        };
    }

    /**
     * The styles a picker offers, best first.
     *
     * @return array<int, self>
     */
    public static function ordered(): array
    {
        return [self::Classic, self::LiquidGlass];
    }

    /**
     * Resolve a stored string to a theme, falling back to the default.
     *
     * Used on the read side so a column that holds an empty string, or a theme
     * removed in a later version, still renders a page instead of aborting.
     */
    public static function fromValue(?string $value): self
    {
        return self::tryFrom((string) $value) ?? self::DEFAULT;
    }

    /**
     * The valid stored values, for an `in` validation rule on the editor.
     *
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_map(fn (self $theme) => $theme->value, self::cases());
    }
}
