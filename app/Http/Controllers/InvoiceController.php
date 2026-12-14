<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class InvoiceController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $invoices = Invoice::with('shipment')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('bill_to', 'like', "%{$search}%");
            }))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices', 'search'));
    }

    public function create(): View
    {
        return view('invoices.form', [
            'invoice' => new Invoice(['issue_date' => now()->toDateString(), 'tax_rate' => 0, 'status' => 'unpaid']),
            'shipments' => Shipment::orderBy('house_bl_number')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Invoice::create($this->validated($request));

        return redirect()->route('invoices.index')->with('success', 'Invoice created.');
    }

    public function edit(Invoice $invoice): View
    {
        return view('invoices.form', [
            'invoice' => $invoice,
            'shipments' => Shipment::orderBy('house_bl_number')->get(),
        ]);
    }

    public function update(Request $request, Invoice $invoice): RedirectResponse
    {
        $invoice->update($this->validated($request, $invoice));

        return redirect()->route('invoices.index')->with('success', 'Invoice updated.');
    }

    public function destroy(Invoice $invoice): RedirectResponse
    {
        $invoice->delete();

        return redirect()->route('invoices.index')->with('success', 'Invoice deleted.');
    }

    private function validated(Request $request, ?Invoice $invoice = null): array
    {
        $data = $request->validate([
            'invoice_number' => ['required', 'string', 'max:80', Rule::unique('invoices', 'invoice_number')->ignore($invoice)],
            'type' => ['required', Rule::in(array_keys(Invoice::TYPES))],
            'shipment_id' => ['nullable', 'integer', 'exists:shipments,id'],
            'bill_to' => ['required', 'string', 'max:160'],
            'gstin' => ['nullable', 'string', 'max:30'],
            'issue_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'subtotal' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'status' => ['required', Rule::in(['unpaid', 'paid', 'overdue'])],
            'notes' => ['nullable', 'string', 'max:3000'],
        ]);

        $data['tax_amount'] = round((float) $data['subtotal'] * (float) $data['tax_rate'] / 100, 2);
        $data['total'] = round((float) $data['subtotal'] + $data['tax_amount'], 2);

        return $data;
    }
}
