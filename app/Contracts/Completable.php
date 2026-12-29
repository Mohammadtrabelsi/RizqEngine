<?php

namespace App\Contracts;

use App\Traits\ChecksCompleteness;

/**
 * A business record that can be checked for missing details.
 *
 * @see ChecksCompleteness
 */
interface Completable
{
    /**
     * @return array<string, array{positive?: bool, when?: array{0: string, 1: string}}>
     */
    public static function completenessRules(): array;

    /**
     * @return list<string>
     */
    public function missingFields(): array;
}
