<?php

use App\Http\Controllers\InvoicePdfController;
use App\Livewire\Invoices\InvoiceCreate;
use App\Livewire\Invoices\InvoiceIndex;
use App\Livewire\Items\ItemIndex;
use App\Livewire\Items\ItemCreate;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('invoice', InvoiceIndex::class)->name('invoice');
    Route::get('invoice/create', InvoiceCreate::class)->name('invoice.create');
    Route::get('item/create', ItemCreate::class)->name('item.create');
    Route::get('item', ItemIndex::class)->name('item');

    Route::get('invoice/pdf/{id}', [InvoicePdfController::class, 'pdf'])->name('invoice.pdf');
});
