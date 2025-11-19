<?php

namespace App\Livewire\Invoices;

use App\Models\Invoice;
use App\Models\Item;
use Livewire\Component;
use Illuminate\Support\Facades\Log;


class InvoiceCreate extends Component
{
    public $client, $email, $tel, $address, $city, $zip;
    public $unitPrice; // Asegúrate de que esta línea solo aparezca una vez
    public $qty, $total, $grandTotal, $id_item = '';

    public $formattedTotal = '$0.00';
    public $formattedGrandTotal = '$0.00';
    public $formattedUnitPrice = '$0.00';

    // Llamar a los datos de la tabla Invoices
    public $items;

    public function mount()
    {
        $this->items = Item::all();
    }
    ////////////////////////////////////////////

    public function save()
    {
        $invoice = Invoice::create(
            $this->only('client', 'email', 'tel', 'address', 'city', 'zip', 'unitPrice', 'qty', 'total', 'grandTotal', 'id_item')
        );

        // $invoice->items()->attach($this->id_item);

        $this->resetInvoiceData();

        $this->dispatch('invoice-saved');

    }

    private function resetInvoiceData()
    {
        $this->reset(['client', 'email', 'tel', 'address', 'city', 'zip', 'id_item']);

        // Restablecer los valores a sus valores por defecto.
        $this->unitPrice = 0;
        $this->qty = 0;
        $this->total = 0;
        $this->grandTotal = 0;

        // Llamar a la función de actualización para restablecer los valores formateados.
        $this->updateFormattedValues();
    }

    private function updateFormattedValues()
    {
        $this->formattedUnitPrice = '$' . number_format((float)$this->unitPrice, 2, '.', '');
        $this->formattedTotal = '$' . number_format((float)$this->total, 2, '.', '');
        $this->formattedGrandTotal = '$' . number_format((float)$this->grandTotal, 2, '.', '');
    }

    public function updatedIdItem($value)
    {
        if (!empty($value)) {
            $item = Item::find($value);
            $this->unitPrice = $item ? $item->price : null;
            $this->qty = 1;
            $this->updateTotal();
        }
    }

    public function updatedUnitPrice()
    {
        // dd("Actualizando unitPrice a {$this->unitPrice}");
        $this->updateTotal();
    }

    public function updatedQty()
    {
        // dd("Actualizando qty a {$this->qty}");
        $this->updateTotal();
    }

    public function updateTotal()
    {
        if (is_numeric($this->unitPrice) && is_numeric($this->qty)) {
            // Calcula los totales
            $this->total = (float)$this->unitPrice * $this->qty;
            $this->grandTotal = $this->total; // Aquí puedes incluir lógicas adicionales como impuestos, etc.
        } else {
            $this->total = 0;
            $this->grandTotal = 0;
        }

        $this->updateFormattedValues();
    }

    public function render()
    {
        return view('livewire.invoices.invoice-create');
    }
}
