<?php

declare(strict_types=1);

use Academe\LaravelJournal\Enums\BalanceUpdateMode;
use Academe\LaravelJournal\Exceptions\InvalidBalanceUpdateMode;
use Illuminate\Support\Arr;

it('resolves the configured on_commit mode', function () {
    config(['journal.balance_update' => 'on_commit']);

    expect(BalanceUpdateMode::fromConfig())->toBe(BalanceUpdateMode::OnCommit);
});

it('resolves the configured immediate mode', function () {
    config(['journal.balance_update' => 'immediate']);

    expect(BalanceUpdateMode::fromConfig())->toBe(BalanceUpdateMode::Immediate);
});

it('falls back to on_commit when the setting is absent', function () {
    // Laravel only substitutes a config() default when the key is
    // genuinely missing, so drop the key rather than nulling it.
    config(['journal' => Arr::except(config('journal'), 'balance_update')]);

    expect(BalanceUpdateMode::fromConfig())->toBe(BalanceUpdateMode::OnCommit);
});

it('rejects an unknown mode, naming the value and the valid ones', function () {
    config(['journal.balance_update' => 'oncommit']);

    expect(fn () => BalanceUpdateMode::fromConfig())
        ->toThrow(
            InvalidBalanceUpdateMode::class,
            'Configured journal.balance_update [oncommit] must be one of: on_commit, immediate.',
        );
});

it('rejects a non-string mode, naming its type', function (mixed $value, string $type) {
    config(['journal.balance_update' => $value]);

    expect(fn () => BalanceUpdateMode::fromConfig())
        ->toThrow(InvalidBalanceUpdateMode::class, "[{$type}]");
})->with([
    'boolean' => [true, 'bool'],
    'explicit null' => [null, 'null'],
]);
