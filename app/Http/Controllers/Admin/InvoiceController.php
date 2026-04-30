<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Order::with('items')->latest()->paginate(20);
        return view('admin.invoices.index', compact('invoices'));
    }

    public function show($id)
    {
        $order = Order::with('items', 'items.product')->findOrFail($id);
        return view('admin.orders.invoice', compact('order'));
    }

    public function download($id)
    {
        $order = Order::with('items', 'items.product')->findOrFail($id);
        return view('admin.orders.invoice-pdf', compact('order'));
    }
}