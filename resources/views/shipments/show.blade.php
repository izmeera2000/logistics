@extends('layouts.app')

@section('title', 'Shipment '.$shipment->house_bl_number)
@section('section', 'Shipments')

@section('content')
    @php($statusVariant = ['in_transit' => 'warning', 'arrived' => 'info', 'delivered' => 'success', 'delayed' => 'danger'][$shipment->status] ?? 'secondary')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">{{ $shipment->house_bl_number }}</h1>
            <p class="page-header-copy">Master B/L {{ $shipment->mbl_number }} · {{ $shipment->consignee }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('shipments.index') }}"><i class="bi bi-arrow-left me-1"></i> Shipments</a>
            @can('manage shipments')
                <a class="btn btn-primary" href="{{ route('shipments.edit', $shipment) }}"><i class="bi bi-pencil me-1"></i> Edit shipment</a>
            @endcan
        </div>
    </div>

    <div class="bento-grid">
        <section class="card bento-card bento-wide">
            <div class="card-header d-flex align-items-center justify-content-between">
                <div><h2 class="card-title mb-0">Shipment status</h2><p class="card-subtitle mb-0 mt-1">Current operational milestone</p></div>
                <span class="badge badge-soft-{{ $statusVariant }} status-badge">{{ str_replace('_', ' ', $shipment->status) }}</span>
            </div>
            <div class="card-body">
                <div class="shipment-route">
                    <div class="route-point"><span class="route-indicator"></span><span class="route-label">Origin</span><strong>{{ $shipment->origin }}</strong><small>ETD {{ $shipment->etd?->format('d M Y') ?? 'Not scheduled' }}</small></div>
                    <div class="route-line"><i class="bi bi-truck"></i></div>
                    <div class="route-point"><span class="route-indicator destination"></span><span class="route-label">Port of loading</span><strong>{{ $shipment->port_of_loading }}</strong><small>ETA {{ $shipment->eta?->format('d M Y') ?? 'Not scheduled' }}</small></div>
                </div>
            </div>
        </section>

        <section class="card bento-card">
            <div class="card-header"><h2 class="card-title mb-0">Cargo &amp; parties</h2></div>
            <div class="card-body">
                <dl class="shipment-facts mb-0">
                    <dt>Product</dt><dd>{{ $shipment->product_description }}</dd>
                    <dt>Carrier</dt><dd>{{ $shipment->carrier ?: 'Not assigned' }}</dd>
                    <dt>Transporter</dt><dd>{{ $shipment->transporter ?: 'Not assigned' }}</dd>
                    <dt>Warehouse</dt><dd>{{ $shipment->warehouse ?: 'Not assigned' }}</dd>
                    <dt>Address</dt><dd>{{ $shipment->warehouse_address ?: 'Not provided' }}</dd>
                </dl>
            </div>
        </section>
    </div>

    <div class="row">
        <div class="col-lg-7">
            <section class="card">
                <div class="card-header">
                    <h2 class="card-title mb-0">Tracking history</h2>
                    <p class="card-subtitle mb-0 mt-1">Time-stamped shipment updates recorded by your team.</p>
                </div>
                <div class="card-body">
                    @forelse ($shipment->events as $event)
                        <article class="tracking-event">
                            <span class="tracking-event-dot"></span>
                            <div class="tracking-event-content">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <strong class="text-capitalize">{{ str_replace('_', ' ', $event->status) }}</strong>
                                    <time class="text-muted small" datetime="{{ $event->occurred_at->toIso8601String() }}">{{ $event->occurred_at->format('d M Y, H:i') }}</time>
                                </div>
                                <p class="mb-1 mt-1">{{ $event->description }}</p>
                                <small class="text-muted">{{ $event->location ?: 'Location not specified' }} · {{ $event->user?->name ?? 'Former team member' }}</small>
                            </div>
                        </article>
                    @empty
                        <div class="empty-state"><i class="bi bi-clock-history"></i><strong>No tracking updates</strong><span>Record a milestone to start the shipment timeline.</span></div>
                    @endforelse
                </div>
            </section>
        </div>
        <div class="col-lg-5">
            @can('manage shipments')
                <section class="card">
                    <div class="card-header">
                        <h2 class="card-title mb-0">Record a milestone</h2>
                        <p class="card-subtitle mb-0 mt-1">Add a carrier update or operational note.</p>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('shipments.events.store', $shipment) }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="event-status">Current status <span class="required">*</span></label>
                                <select id="event-status" class="form-select @error('status') is-invalid @enderror" name="status" required>
                                    @foreach (['in_transit' => 'In transit', 'arrived' => 'Arrived', 'delivered' => 'Delivered', 'delayed' => 'Delayed'] as $value => $label)
                                        <option value="{{ $value }}" @selected(old('status', $shipment->status) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="event-location">Location</label>
                                <input id="event-location" class="form-control @error('location') is-invalid @enderror" name="location" value="{{ old('location') }}" placeholder="e.g. Port Klang, Selangor">
                                <div class="form-text">Port, terminal, warehouse, or city for this update.</div>
                                @error('location')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="event-time">Update time <span class="required">*</span></label>
                                <input id="event-time" type="datetime-local" class="form-control @error('occurred_at') is-invalid @enderror" name="occurred_at" value="{{ old('occurred_at', now()->format('Y-m-d\TH:i')) }}" max="{{ now()->format('Y-m-d\TH:i') }}" required>
                                @error('occurred_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="event-description">Update details <span class="required">*</span></label>
                                <textarea id="event-description" class="form-control @error('description') is-invalid @enderror" name="description" rows="3" placeholder="e.g. Vessel arrived and container discharged at terminal." required>{{ old('description') }}</textarea>
                                <div class="form-text">Include the carrier update, handover, or exception details.</div>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-plus-circle me-1"></i> Add tracking update</button>
                        </form>
                    </div>
                </section>
            @endcan

            @if ($shipment->invoices->isNotEmpty())
                <section class="card">
                    <div class="card-header"><h2 class="card-title mb-0">Linked invoices</h2></div>
                    <div class="card-body">
                        @foreach ($shipment->invoices as $invoice)
                            <div class="d-flex justify-content-between gap-3 {{ $loop->first ? '' : 'border-top pt-3 mt-3' }}">
                                <div><strong>{{ $invoice->invoice_number }}</strong><small class="d-block text-muted">{{ \App\Models\Invoice::TYPES[$invoice->type] ?? $invoice->type }}</small></div>
                                <strong>RM {{ number_format((float) $invoice->total, 2) }}</strong>
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
