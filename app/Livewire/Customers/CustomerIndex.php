<?php

namespace App\Livewire\Customers;

use App\Services\CustomerService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class CustomerIndex extends Component
{
    use WithPagination;

    protected $paginationTheme = 'bootstrap';

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'city')]
    public string $city = '';

    #[Url(as: 'country')]
    public string $country = '';

    /** Filter by presence of a tax id: '' = all, 'yes', 'no'. */
    #[Url(as: 'tax')]
    public string $hasTaxId = '';

    public function mount(): void
    {
        abort_if(Gate::denies('access_customers'), 403);
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingCity(): void
    {
        $this->resetPage();
    }

    public function updatingCountry(): void
    {
        $this->resetPage();
    }

    public function updatingHasTaxId(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'city', 'country', 'hasTaxId']);
        $this->resetPage();
    }

    public function delete(int $id, CustomerService $customers): void
    {
        abort_if(Gate::denies('delete_customers'), 403);

        $customers->delete($id);

        session()->flash('warning', trans('people.customer-deleted'));
    }

    public function render(CustomerService $customers)
    {
        $page = $customers->paginate($this->search, 12, [
            'city' => $this->city,
            'country' => $this->country,
            'hasTaxId' => $this->hasTaxId,
        ]);

        // Mini profile on each card (sums are raw cents).
        (new Collection($page->items()))
            ->loadCount('sales')
            ->loadSum('sales as sales_total_cents', 'total_amount')
            ->loadSum('sales as sales_due_cents', 'due_amount');

        return view('livewire.customers.customer-index', [
            'customers' => $page,
            'cities' => $customers->cities(),
            'countries' => $customers->countries(),
        ])->layout('components.layouts.admin', ['title' => __('customer.customers')]);
    }
}
