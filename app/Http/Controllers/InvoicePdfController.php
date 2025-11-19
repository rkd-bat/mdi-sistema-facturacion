<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class InvoicePdfController extends Controller
{
    public function pdf($invoiceId)
    {
        $invoice = Invoice::find($invoiceId);
        if (!$invoice) {
            abort(404, 'Invoice not found.');
        }

        $pdf = Pdf::loadView('pdf', ['invoice' => $invoice]);
        return $pdf->stream();
    }
}
