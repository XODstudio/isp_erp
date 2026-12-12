<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Livewire\Customer\OrderPortal;
use App\Livewire\Admin\ErpDashboard;
use App\Livewire\Auth\Login;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;

// Portal Pelanggan (Publik)
Route::get('/', OrderPortal::class)->name('home');

// Auth Admin
Route::get('/login', Login::class)->name('login')->middleware('guest');
Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
})->name('logout')->middleware('auth');

// Back-Office ERP (Wajib Login)
Route::get('/admin', ErpDashboard::class)->name('admin.erp')->middleware('auth');

// Cetak Quotation PDF
Route::get('/quotation/{order}/pdf', function (Order $order) {
    $order->load('items.service', 'technicianTeam');
    $pdf = Pdf::loadView('pdf.quotation', ['order' => $order])->setPaper('a4', 'portrait');
    return $pdf->stream("Quotation-{$order->order_number}.pdf");
})->name('quotation.pdf');
