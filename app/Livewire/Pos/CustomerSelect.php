<?php

namespace App\Livewire\Pos;

use Livewire\Component;

class CustomerSelect extends Component
{
    public $customers;

    public $customer_id;

    public function updatedCustomerId($value): void
    {
        $this->dispatch('posCustomerSelected', customerId: $value);
    }

    public function render()
    {
        return view('livewire.pos.customer-select');
    }
}
