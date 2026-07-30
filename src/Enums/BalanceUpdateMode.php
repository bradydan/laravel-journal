<?php

declare(strict_types=1);

namespace Academe\LaravelJournal\Enums;

use Academe\LaravelJournal\Exceptions\InvalidBalanceUpdateMode;

/**
 * When the cached journals.balance column is recomputed. The backing
 * values are the strings config('journal.balance_update') accepts.
 *
 * Resolving the setting through this enum rather than comparing the raw
 * config string means an unrecognised value is reported as the
 * configuration error it is. A plain `!== 'on_commit'` test treats every
 * typo ('oncommit', 'commit', a stray boolean) as immediate mode, which
 * is the mode that silently gives up the batching a caller asked for —
 * so the mistake shows up only as unexplained extra writes.
 */
enum BalanceUpdateMode: string
{
    case OnCommit = 'on_commit';
    case Immediate = 'immediate';

    /**
     * The configured mode, defaulting to on_commit when the key is absent.
     *
     * @throws InvalidBalanceUpdateMode
     */
    public static function fromConfig(): self
    {
        $value = config('journal.balance_update', self::OnCommit->value);

        $mode = is_string($value) ? self::tryFrom($value) : null;

        if ($mode === null) {
            throw new InvalidBalanceUpdateMode(sprintf(
                'Configured journal.balance_update [%s] must be one of: %s.',
                is_string($value) ? $value : get_debug_type($value),
                implode(', ', array_column(self::cases(), 'value')),
            ));
        }

        return $mode;
    }
}
