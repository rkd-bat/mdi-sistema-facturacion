<?php

namespace App\Livewire\Invoices;

use App\Models\Invoice;
use Livewire\Component;

class InvoiceIndex extends Component
{
    // Llamar a los datos de la tabla Invoices
    public $invoices;

    public function mount()
    {
        $this->invoices = Invoice::all();
    }
    /////////////////////////////////////////

    // public function destroy($invoiceId) {
    //     $invoice = Invoice::find($invoiceId);

    //     $invoice->delete();

    //     $this->invoices = Invoice::all();
    // }

    public function confirmDeletion($invoiceId)
    {
        // Emitir evento a JavaScript con el ID del invoice
        $this->dispatch('confirmDeletion', $invoiceId);
    }

    protected $listeners = ['confirm-Delete' => 'destroy'];

    public function destroy($invoiceId)
    {
        $invoice = Invoice::find($invoiceId);
        if ($invoice) {
            $invoice->delete();
            $this->invoices = Invoice::all();
        }
    }

    public function render()
    {
        return view('livewire.invoices.invoice');
    }
}
