@extends('layouts.app')

@php($editing = $invoice->exists)
@section('title', $editing ? 'Edit invoice' : 'New invoice')
@section('section', 'Invoices')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">{{ $editing ? 'Edit invoice' : 'New invoice' }}</h1>
            <p class="page-header-copy">Issue an invoice and calculate tax totals from the entered rate.</p>
        </div>
        <a href="{{ route('invoices.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to invoices</a>
    </div>

    <form method="POST" action="{{ $editing ? route('invoices.update', $invoice) : route('invoices.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        @if ($errors->any())<div class="alert alert-danger" role="alert">Please review the highlighted fields and try again.</div>@endif

        <section class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Invoice details</h2>
                <p class="card-subtitle mb-0 mt-1">Choose the document type and the shipment it belongs to.</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="invoice_number">Invoice number <span class="required">*</span></label>
                        <input id="invoice_number" name="invoice_number" class="form-control @error('invoice_number') is-invalid @enderror" value="{{ old('invoice_number', $invoice->invoice_number) }}" placeholder="e.g. MBL-INV-2026-001" required>
                        <div class="form-text">Use your finance team's unique invoice numbering sequence.</div>
                        @error('invoice_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="type">Invoice type <span class="required">*</span></label>
                        <select id="type" name="type" class="form-select @error('type') is-invalid @enderror" required>
                            <option value="">Select type</option>
                            @foreach (\App\Models\Invoice::TYPES as $value => $label)
                                <option value="{{ $value }}" @selected(old('type', $invoice->type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Choose the document type required for this transaction.</div>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="bill_to">Bill to / consignee <span class="required">*</span></label>
                        <input id="bill_to" name="bill_to" class="form-control @error('bill_to') is-invalid @enderror" value="{{ old('bill_to', $invoice->bill_to) }}" placeholder="e.g. Northstar Retail Sdn. Bhd." required>
                        @error('bill_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="gstin">GSTIN</label>
                        <input id="gstin" name="gstin" class="form-control @error('gstin') is-invalid @enderror" value="{{ old('gstin', $invoice->gstin) }}" placeholder="e.g. C1234567890">
                        <div class="form-text">Enter the customer's tax registration ID if applicable.</div>
                        @error('gstin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="shipment_id">Linked shipment</label>
                        <select id="shipment_id" name="shipment_id" class="form-select @error('shipment_id') is-invalid @enderror">
                            <option value="">No shipment linked</option>
                            @foreach ($shipments as $shipment)
                                <option value="{{ $shipment->id }}" @selected((string) old('shipment_id', $invoice->shipment_id) === (string) $shipment->id)>{{ $shipment->house_bl_number }} · {{ $shipment->consignee }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Optionally link this invoice to a shipment's House B/L.</div>
                        @error('shipment_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="status">Payment status <span class="required">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (['unpaid' => 'Unpaid', 'paid' => 'Paid', 'overdue' => 'Overdue'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $invoice->status ?: 'unpaid') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">Mark paid only after payment has been received and reconciled.</div>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Dates &amp; amount</h2>
                <p class="card-subtitle mb-0 mt-1">Tax and grand total are calculated when the invoice is saved.</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="issue_date">Issue date <span class="required">*</span></label>
                        <input type="date" id="issue_date" name="issue_date" class="form-control @error('issue_date') is-invalid @enderror" value="{{ old('issue_date', $invoice->issue_date?->format('Y-m-d')) }}" required>
                        <div class="form-text">Date the invoice is issued to the customer.</div>
                        @error('issue_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="due_date">Due date</label>
                        <input type="date" id="due_date" name="due_date" class="form-control @error('due_date') is-invalid @enderror" value="{{ old('due_date', $invoice->due_date?->format('Y-m-d')) }}">
                        <div class="form-text">Leave blank if payment has no fixed due date.</div>
                        @error('due_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="subtotal">Subtotal (RM) <span class="required">*</span></label>
                        <input type="number" step="0.01" min="0" id="subtotal" name="subtotal" class="form-control @error('subtotal') is-invalid @enderror" value="{{ old('subtotal', $invoice->subtotal) }}" placeholder="e.g. 1250.00" required>
                        <div class="form-text">Amount before tax in Malaysian ringgit (RM).</div>
                        @error('subtotal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="tax_rate">Tax rate (%) <span class="required">*</span></label>
                        <input type="number" step="0.01" min="0" max="100" id="tax_rate" name="tax_rate" class="form-control @error('tax_rate') is-invalid @enderror" value="{{ old('tax_rate', $invoice->tax_rate ?? 0) }}" required>
                        <div class="form-text">Enter the rate approved for this invoice (e.g. 8 or 10).</div>
                        @error('tax_rate')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="total-preview">Total including tax</label>
                        <div class="form-control computed-total" id="total-preview">RM {{ number_format((float) old('subtotal', $invoice->subtotal ?? 0) * (1 + (float) old('tax_rate', $invoice->tax_rate ?? 0) / 100), 2) }}</div>
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="notes">Notes</label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror" placeholder="e.g. Please quote the invoice number when making payment.">{{ old('notes', $invoice->notes) }}</textarea>
                        @error('notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a class="btn btn-outline-secondary" href="{{ route('invoices.index') }}">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $editing ? 'Save changes' : 'Create invoice' }}</button>
        </div>
    </form>
@endsection

@push('scripts')
<script>
    const subtotal = document.getElementById('subtotal');
    const taxRate = document.getElementById('tax_rate');
    const totalPreview = document.getElementById('total-preview');
    const updateTotal = () => {
        const total = (Number(subtotal.value) || 0) * (1 + (Number(taxRate.value) || 0) / 100);
        totalPreview.textContent = new Intl.NumberFormat('en-MY', { style: 'currency', currency: 'MYR' }).format(total);
    };
    subtotal.addEventListener('input', updateTotal);
    taxRate.addEventListener('input', updateTotal);
</script>
@endpush
