@extends('layouts.app')

@php($editing = $shipment->exists)
@section('title', $editing ? 'Edit shipment' : 'New shipment')
@section('section', 'Shipments')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">{{ $editing ? 'Edit shipment' : 'New shipment' }}</h1>
            <p class="page-header-copy">Capture bill of lading details, routing, and delivery information.</p>
        </div>
        <a href="{{ route('shipments.index') }}" class="btn btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i> Back to shipments</a>
    </div>

    <form method="POST" action="{{ $editing ? route('shipments.update', $shipment) : route('shipments.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        @if ($errors->any())<div class="alert alert-danger" role="alert">Please review the highlighted fields and try again.</div>@endif

        <section class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Bill of lading</h2>
                <p class="card-subtitle mb-0 mt-1">Identify the master and house shipment references.</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="mbl_number">Master B/L (MBL) <span class="required">*</span></label>
                        <input id="mbl_number" name="mbl_number" class="form-control @error('mbl_number') is-invalid @enderror" value="{{ old('mbl_number', $shipment->mbl_number) }}" placeholder="e.g. MAEU123456789" required>
                        <div class="form-text">The shipping line's master bill of lading reference.</div>
                        @error('mbl_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="house_bl_number">House B/L <span class="required">*</span></label>
                        <input id="house_bl_number" name="house_bl_number" class="form-control @error('house_bl_number') is-invalid @enderror" value="{{ old('house_bl_number', $shipment->house_bl_number) }}" placeholder="e.g. MBL-KL-2026-0042" required>
                        <div class="form-text">Your unique shipment reference; it must not already be in use.</div>
                        @error('house_bl_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="consignee">Consignee <span class="required">*</span></label>
                        <input id="consignee" name="consignee" class="form-control @error('consignee') is-invalid @enderror" value="{{ old('consignee', $shipment->consignee) }}" placeholder="e.g. Northstar Retail Sdn. Bhd." required>
                        @error('consignee')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="status">Shipment status <span class="required">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (['in_transit' => 'In transit', 'arrived' => 'Arrived', 'delivered' => 'Delivered', 'delayed' => 'Delayed'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('status', $shipment->status ?: 'in_transit') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <div class="form-text">The latest known operational status.</div>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Route &amp; schedule</h2>
                <p class="card-subtitle mb-0 mt-1">Set ports of loading, origin, and planned vessel dates.</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <label class="form-label" for="port_of_loading">Port of loading <span class="required">*</span></label>
                        <input id="port_of_loading" name="port_of_loading" class="form-control @error('port_of_loading') is-invalid @enderror" value="{{ old('port_of_loading', $shipment->port_of_loading) }}" placeholder="e.g. Port Klang, Malaysia" required>
                        @error('port_of_loading')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="origin">Origin <span class="required">*</span></label>
                        <input id="origin" name="origin" class="form-control @error('origin') is-invalid @enderror" value="{{ old('origin', $shipment->origin) }}" placeholder="e.g. Shenzhen, China" required>
                        @error('origin')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="etd">ETD · Estimated departure</label>
                        <input type="date" id="etd" name="etd" class="form-control @error('etd') is-invalid @enderror" value="{{ old('etd', $shipment->etd?->format('Y-m-d')) }}">
                        <div class="form-text">Choose the planned departure date from the booking.</div>
                        @error('etd')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="eta">ETA · Estimated arrival</label>
                        <input type="date" id="eta" name="eta" class="form-control @error('eta') is-invalid @enderror" value="{{ old('eta', $shipment->eta?->format('Y-m-d')) }}">
                        <div class="form-text">Arrival date must be on or after departure.</div>
                        @error('eta')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <section class="card">
            <div class="card-header">
                <h2 class="card-title mb-0">Cargo &amp; delivery</h2>
                <p class="card-subtitle mb-0 mt-1">Product, carrier, warehouse, and inland transporter details.</p>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-12">
                        <label class="form-label" for="product_description">Product description <span class="required">*</span></label>
                        <textarea id="product_description" name="product_description" rows="3" class="form-control @error('product_description') is-invalid @enderror" placeholder="e.g. 240 cartons of LED lighting, 1,200 kg gross, 8 pallets" required>{{ old('product_description', $shipment->product_description) }}</textarea>
                        <div class="form-text">Describe goods and include quantity, packaging, weight, or dimensions when known.</div>
                        @error('product_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="carrier">Carrier</label>
                        <input id="carrier" name="carrier" class="form-control @error('carrier') is-invalid @enderror" value="{{ old('carrier', $shipment->carrier) }}" placeholder="e.g. Maersk Line">
                        @error('carrier')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="transporter">Transporter</label>
                        <input id="transporter" name="transporter" class="form-control @error('transporter') is-invalid @enderror" value="{{ old('transporter', $shipment->transporter) }}" placeholder="e.g. ABC Haulage Sdn. Bhd.">
                        @error('transporter')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="warehouse">Warehouse</label>
                        <input id="warehouse" name="warehouse" class="form-control @error('warehouse') is-invalid @enderror" value="{{ old('warehouse', $shipment->warehouse) }}" placeholder="e.g. Port Klang Free Zone Warehouse 3">
                        @error('warehouse')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="warehouse_address">Warehouse address</label>
                        <textarea id="warehouse_address" name="warehouse_address" rows="2" class="form-control @error('warehouse_address') is-invalid @enderror" placeholder="e.g. Lot 8, Jalan FZ 1, 42000 Port Klang, Selangor">{{ old('warehouse_address', $shipment->warehouse_address) }}</textarea>
                        @error('warehouse_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </section>

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a class="btn btn-outline-secondary" href="{{ route('shipments.index') }}">Cancel</a>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check2 me-1"></i>{{ $editing ? 'Save changes' : 'Create shipment' }}</button>
        </div>
    </form>
@endsection
