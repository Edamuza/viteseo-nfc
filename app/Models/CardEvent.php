<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One recorded moment in a card's life, for the owner's Insights page.
 * Written only by App\Services\CardInsights; see the migration for what is
 * deliberately never stored.
 */
class CardEvent extends Model
{
    public const VIEW         = 'view';
    public const QR_SCAN      = 'qr_scan';
    public const CLICK        = 'click';
    public const CONTACT_SAVE = 'contact_save';
    public const WALLET_ADD   = 'wallet_add';

    /** Events are facts: written once, never edited. */
    public const UPDATED_AT = null;

    protected $fillable = [
        'card_id', 'type', 'source', 'device', 'country',
        'target_kind', 'target_label', 'target_url', 'visitor',
    ];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public function card(): BelongsTo
    {
        return $this->belongsTo(Card::class);
    }
}
