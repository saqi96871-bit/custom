<?php

use App\Models\Sale;
use Illuminate\Support\Facades\Route;

Route::get('/layout', function () {
    return view('layout.app');
});
Route::get('pdf/view/{sales}', function (Sale $sales) {
    $sales->load(['customer', 'items.product']);
    return view('pdf.invoice', ['sales' => $sales]);
})->name('pdf.invoice');
