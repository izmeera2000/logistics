@extends('layouts.app')

@section('title', 'Invoices')
@section('section', 'Invoices')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Invoices</h1>
            <p class="page-header-copy">Manage GST, tax, payment, and debit invoices in one place.</p>
        </div>
        @can('manage invoices')
            <a href="{{ route('invoices.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Create invoice</a>
        @endcan
    </div>

    <section class="card">
        <div class="card-header d-flex align-items-center justify-content-between gap-3">
            <div>
                <h2 class="card-title mb-0">Invoice register</h2>
                <p class="card-subtitle mb-0 mt-1">Billing documents and their payment status.</p>
            </div>
            <span class="badge text-bg-secondary">{{ $invoices->total() }} total</span>
        </div>
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('invoices.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md">
                    <label class="visually-hidden" for="invoice-search">Search invoices</label>
                    <input id="invoice-search" name="search" value="{{ $search }}" class="form-control toolbar-search" placeholder="Search invoice or customer">
                </div>
                <div class="col-12 col-md-auto"><button class="btn btn-outline-secondary w-100" type="submit"><i class="bi bi-search me-1"></i> Search</button></div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>INVOICE</th><th>TYPE</th><th>BILL TO</th><th>SHIPMENT</th><th>ISSUE DATE</th><th>TOTAL</th><th>STATUS</th><th class="text-end">ACTIONS</th></tr></thead>
                <tbody>
                @forelse ($invoices as $invoice)
                    @php($statusVariant = ['unpaid' => 'warning', 'overdue' => 'danger', 'paid' => 'success'][$invoice->effective_status] ?? 'secondary')
                    <tr>
                        <td class="fw-semibold">{{ $invoice->invoice_number }}</td>
                        <td><span class="badge text-bg-light invoice-type">{{ \App\Models\Invoice::TYPES[$invoice->type] ?? $invoice->type }}</span></td>
                        <td>{{ $invoice->bill_to }}<small class="d-block text-muted">{{ $invoice->gstin ?: 'GSTIN not provided' }}</small></td>
                        <td>{{ $invoice->shipment?->house_bl_number ?? '—' }}</td>
                        <td>{{ $invoice->issue_date->format('d M Y') }}</td>
                        <td class="amount-cell">RM {{ number_format((float) $invoice->total, 2) }}</td>
                        <td><span class="badge badge-soft-{{ $statusVariant }} status-badge">{{ $invoice->effective_status }}</span></td>
                        <td class="text-end table-actions">
                            @can('manage invoices')
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('invoices.edit', $invoice) }}" title="Edit invoice" aria-label="Edit invoice"><i class="bi bi-pencil"></i></a>
                                <form class="d-inline" method="POST" action="{{ route('invoices.destroy', $invoice) }}" onsubmit="return confirm('Delete this invoice?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete invoice" aria-label="Delete invoice"><i class="bi bi-trash3"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8"><div class="empty-state"><i class="bi bi-receipt"></i><strong>No invoices found</strong><span>Record your first invoice to see it here.</span></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($invoices->hasPages())<div class="pagination-wrap">{{ $invoices->links() }}</div>@endif
    </section>
@endsection
