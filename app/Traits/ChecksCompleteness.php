<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

/**
 * Finds the details a record is still missing. Each model lists them once in
 * completenessRules(), which drives both the per-record check and the query.
 */
trait ChecksCompleteness
{
    /**
     * Column => options. "positive": a number that must be above zero.
     * "when": [column, value] that makes the detail required.
     *
     * @return array<string, array{positive?: bool, when?: array{0: string, 1: string}}>
     */
    abstract public static function completenessRules(): array;

    /**
     * @return list<string> Names of the required columns left empty.
     */
    public function missingFields(): array
    {
        $missing = [];

        foreach (static::completenessRules() as $column => $rule) {
            if (isset($rule['when']) && $this->getAttribute($rule['when'][0]) !== $rule['when'][1]) {
                continue;
            }

            $value = $this->getAttributes()[$column] ?? null;

            if (($rule['positive'] ?? false) ? (float) $value <= 0 : trim((string) $value) === '') {
                $missing[] = $column;
            }
        }

        return $missing;
    }

    /**
     * @param  Builder<static>  $query
     * @return Builder<static>
     */
    public function scopeIncomplete(Builder $query): Builder
    {
        return $query->where(function (Builder $query) {
            foreach (static::completenessRules() as $column => $rule) {
                $query->orWhere(function (Builder $query) use ($column, $rule) {
                    if (isset($rule['when'])) {
                        $query->where($rule['when'][0], $rule['when'][1]);
                    }

                    $query->where(function (Builder $query) use ($column, $rule) {
                        $query->whereNull($column);

                        ($rule['positive'] ?? false)
                            ? $query->orWhere($column, '<=', 0)
                            : $query->orWhereRaw('trim('.$query->getGrammar()->wrap($column).") = ''");
                    });
                });
            }
        });
    }
}
