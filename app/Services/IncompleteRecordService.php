<?php

namespace App\Services;

use App\Enums\NotificationType;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Notifications\DatabaseNotification;
use Illuminate\Support\Str;

/**
 * Products, suppliers and customers whose information is still incomplete.
 */
class IncompleteRecordService
{
    /** @var array<string, class-string<Product|Supplier|Customer>> */
    public const TYPES = [
        'products' => Product::class,
        'suppliers' => Supplier::class,
        'customers' => Customer::class,
    ];

    public function __construct(private readonly AdminNotifier $notifier) {}

    /**
     * @return array<string, int> Number of incomplete records per type.
     */
    public function counts(): array
    {
        return array_map(fn (string $model) => $model::query()->incomplete()->count(), self::TYPES);
    }

    public function paginate(string $type, int $perPage = 20): LengthAwarePaginator
    {
        return self::TYPES[$type]::query()->incomplete()->latest('id')->paginate($perPage);
    }

    /**
     * Replace any unread warning about this record with an up-to-date one.
     */
    public function announce(Product|Supplier|Customer $record): void
    {
        $this->withdraw($record);

        $missing = $record->missingFields();

        if ($missing === []) {
            return;
        }

        $subject = Str::snake(class_basename($record));

        $this->notifier->notify(
            NotificationType::Incomplete,
            'incomplete',
            $subject,
            (string) $record->getAttribute($subject.'_name'),
            route(Str::plural($subject).'.edit', $record->getKey(), absolute: false),
            ['record_id' => $record->getKey(), 'missing' => $missing],
        );
    }

    public function withdraw(Product|Supplier|Customer $record): void
    {
        DatabaseNotification::query()
            ->whereNull('read_at')
            ->where('data->category', NotificationType::Incomplete->value)
            ->where('data->subject', Str::snake(class_basename($record)))
            ->where('data->record_id', $record->getKey())
            ->delete();
    }
}
