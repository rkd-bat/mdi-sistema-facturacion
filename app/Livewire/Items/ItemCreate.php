<?php

namespace App\Livewire\Items;

use App\Models\Item;
use Livewire\Component;

class ItemCreate extends Component
{
    public $name, $price;

    public function save()
    {
        // $item = Item::create([
        //     'name' => $this->name,
        //     'price' => $this->price
        // ]);

        $item = Item::create(
            $this->only('name', 'price')
        );

        $this->reset(['name', 'price']);

        $this->dispatch('item-saved');
    }

    public function render()
    {
        return view('livewire.items.item-create');
    }
}
