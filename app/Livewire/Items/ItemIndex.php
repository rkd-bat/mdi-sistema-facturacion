<?php

namespace App\Livewire\Items;

use App\Models\Item;
use Livewire\Component;

class ItemIndex extends Component
{
    public $name, $price;

    public $open = false;

    public $itemEditId = '';

    // Llamar a los datos de la tabla Invoices
    public $items;

    public function mount()
    {
        $this->items = Item::all();
    }
    ////////////////////////////////////////////

    public $itemEdit = [
        'name' => '',
        'price' => ''
    ];

    public function edit($itemId)
    {
        $this->open = true;

        $this->itemEditId = $itemId;

        $item = Item::find($itemId);

        $this->itemEdit['name'] = $item->name;
        $this->itemEdit['price'] = $item->price;
    }

    public function update()
    {
        $item = Item::find($this->itemEditId);

        $item->update([
            'name' => $this->itemEdit['name'],
            'price' => $this->itemEdit['price']
        ]);

        $this->reset(['name', 'price', 'open']);

        $this->items = Item::all();
    }

    public function confirmDeletion($itemId)
    {
        // Emitir evento a JavaScript con el ID del invoice
        $this->dispatch('confirmDeletion', $itemId);
    }

    protected $listeners = ['confirm-Delete' => 'destroy'];

    public function destroy($itemId)
    {
        $items = Item::find($itemId);
        if ($items) {
            $items->delete();
            $this->items = Item::all();
        }
    }

    public function render()
    {
        return view('livewire.items.item');
    }
}
