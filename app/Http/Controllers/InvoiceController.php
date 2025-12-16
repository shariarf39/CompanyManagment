<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index() {
        $invoices = Invoice::all();
        return view('invoices.index', compact('invoices'));
    }
    public function store(Request $request) {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'email' => 'required|email',
            'type' => 'required|in:cost,revenue',
            'items' => 'required',
            'total_cost' => 'required|numeric',
        ]);
        $latest = Invoice::orderBy('id', 'desc')->first();
        $nextNumber = $latest ? $latest->id + 1 : 1;
        $invoiceNumber = 'INV-' . str_pad($nextNumber, 5, '0', STR_PAD_LEFT);
        $invoice = Invoice::create([
            'company_name' => $request->company_name,
            'customer_name' => $request->customer_name,
            'email' => $request->email,
            'type' => $request->type,
            'items' => json_encode($request->items),
            'total_cost' => $request->total_cost,
            'invoice_number' => $invoiceNumber,
        ]);

        // Send email based on type
        $recipient = $request->type === 'cost' ? 'fabtechit8@gmail.com' : $request->email;
        \Mail::raw('New invoice created.\nInvoice Number: ' . $invoiceNumber, function ($message) use ($recipient) {
            $message->to($recipient)
                ->subject('New Invoice Notification');
        });

        return redirect()->back()->with('success', 'Invoice created and email sent!');
    }
    public function destroy($id) {
        Invoice::findOrFail($id)->delete();
        return redirect()->back();
    }
    public function update(Request $request, $id) {
        $invoice = Invoice::findOrFail($id);
        $invoice->update([
            'customer_name' => $request->customer_name,
            'items' => json_encode($request->items),
            'total_cost' => $request->total_cost,
        ]);
        return redirect()->back();
    }

    public function print($id) {
        $invoice = Invoice::findOrFail($id);
        // Decode items if stored as JSON
        if (is_string($invoice->items)) {
            $invoice->items = implode(', ', json_decode($invoice->items, true) ?? []);
        }
        return view('invoices.print', compact('invoice'));
    }
}
