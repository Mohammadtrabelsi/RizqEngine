<?php

namespace App\Services;

use App\Models\Currency;
use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Owns all persistence for currencies. Normalises the ISO code to upper case
 * so callers do not have to remember to.
 */
class CurrencyService
{
    public function __construct(private readonly SettingService $settings) {}

    public function paginate(?string $search = null, int $perPage = 12): LengthAwarePaginator
    {
        return Currency::query()
            ->when($search, function ($query) use ($search) {
                $term = '%'.$search.'%';
                $query->where('currency_name', 'like', $term)
                    ->orWhere('code', 'like', $term);
            })
            ->latest()
            ->paginate($perPage);
    }

    public function create(array $data): Currency
    {
        return Currency::create($this->normalize($data));
    }

    public function update(int $id, array $data): Currency
    {
        $currency = Currency::findOrFail($id);
        $currency->update($this->normalize($data));

        return $currency;
    }

    /**
     * Make a currency the store-wide default used to format every amount.
     * Stored amounts are not converted.
     */
    public function setDefault(int $id): Currency
    {
        $currency = Currency::findOrFail($id);
        $this->settings->update(['default_currency_id' => $currency->id]);

        return $currency;
    }

    public function defaultId(): ?int
    {
        $id = Setting::query()->value('default_currency_id');

        return $id === null ? null : (int) $id;
    }

    /**
     * @throws ValidationException when the currency is the default one
     */
    public function delete(int $id): void
    {
        $currency = Currency::findOrFail($id);

        if ($currency->id === $this->defaultId()) {
            throw ValidationException::withMessages(['currency' => __('currency.cannot_delete_default')]);
        }

        $currency->delete();
    }

    protected function normalize(array $data): array
    {
        if (isset($data['code'])) {
            $data['code'] = Str::upper($data['code']);
        }

        return $data;
    }
}
