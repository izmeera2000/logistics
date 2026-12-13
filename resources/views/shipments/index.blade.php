@extends('layouts.app')

@section('title', 'Shipments')
@section('section', 'Shipments')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Shipments</h1>
            <p class="page-header-copy">Track bills of lading, movement milestones, and delivery parties.</p>
        </div>
        @can('manage shipments')
            <a href="{{ route('shipments.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i> Create shipment</a>
        @endcan
    </div>

    <section class="card">
        <div class="card-header d-flex align-items-center justify-content-between gap-3">
            <div>
                <h2 class="card-title mb-0">Shipment register</h2>
                <p class="card-subtitle mb-0 mt-1">Master and house bills with current routing details.</p>
            </div>
            <span class="badge text-bg-secondary">{{ $shipments->total() }} total</span>
        </div>
        <div class="card-body border-bottom">
            <form method="GET" action="{{ route('shipments.index') }}" class="row g-2 align-items-center">
                <div class="col-12 col-md">
                    <label class="visually-hidden" for="shipment-search">Search shipments</label>
                    <input id="shipment-search" name="search" value="{{ $search }}" class="form-control toolbar-search" placeholder="Search B/L, consignee, or carrier">
                </div>
                <div class="col-8 col-md-auto">
                    <label class="visually-hidden" for="shipment-status">Filter by status</label>
                    <select id="shipment-status" class="form-select" name="status">
                        <option value="">All statuses</option>
                        @foreach (['in_transit' => 'In transit', 'arrived' => 'Arrived', 'delivered' => 'Delivered', 'delayed' => 'Delayed'] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-4 col-md-auto"><button class="btn btn-outline-secondary w-100" type="submit"><i class="bi bi-funnel me-1"></i> Filter</button></div>
            </form>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>HOUSE B/L</th><th>MBL</th><th>CONSIGNEE / CARRIER</th><th>ORIGIN / POL</th><th>ETD / ETA</th><th>STATUS</th><th class="text-end">ACTIONS</th></tr></thead>
                <tbody>
                @forelse ($shipments as $shipment)
                    @php($statusVariant = ['in_transit' => 'warning', 'arrived' => 'info', 'delivered' => 'success', 'delayed' => 'danger'][$shipment->status] ?? 'secondary')
                    <tr>
                        <td class="fw-semibold"><a href="{{ route('shipments.show', $shipment) }}">{{ $shipment->house_bl_number }}</a></td>
                        <td>{{ $shipment->mbl_number }}</td>
                        <td>{{ $shipment->consignee }}<small class="d-block text-muted">{{ $shipment->carrier ?: 'Carrier not set' }}</small></td>
                        <td>{{ $shipment->origin }}<small class="d-block text-muted">{{ $shipment->port_of_loading }}</small></td>
                        <td>{{ $shipment->etd?->format('d M') ?? '—' }} <span class="text-muted">/</span> {{ $shipment->eta?->format('d M Y') ?? '—' }}</td>
                        <td><span class="badge badge-soft-{{ $statusVariant }} status-badge">{{ str_replace('_', ' ', $shipment->status) }}</span></td>
                        <td class="text-end table-actions">
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('shipments.show', $shipment) }}" title="View tracking" aria-label="View tracking"><i class="bi bi-clock-history"></i></a>
                            @can('manage shipments')
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('shipments.edit', $shipment) }}" title="Edit shipment" aria-label="Edit shipment"><i class="bi bi-pencil"></i></a>
                                <form class="d-inline" method="POST" action="{{ route('shipments.destroy', $shipment) }}" onsubmit="return confirm('Delete this shipment?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete shipment" aria-label="Delete shipment"><i class="bi bi-trash3"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7"><div class="empty-state"><i class="bi bi-box-seam"></i><strong>No matching shipments</strong><span>Adjust your search or create a shipment.</span></div></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        @if ($shipments->hasPages())<div class="pagination-wrap">{{ $shipments->links() }}</div>@endif
    </section>
@endsection
