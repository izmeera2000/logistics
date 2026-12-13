@extends('layouts.app')

@section('title', 'Overview')
@section('section', 'Overview')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <h1 class="page-title">Good {{ now()->hour < 12 ? 'morning' : (now()->hour < 18 ? 'afternoon' : 'evening') }}, {{ explode(' ', auth()->user()->name)[0] }}</h1>
            <p class="page-header-copy">Your logistics operations at a glance.</p>
        </div>
        @can('manage shipments')
            <a class="btn btn-primary" href="{{ route('shipments.create') }}"><i class="bi bi-plus-lg me-1"></i> New shipment</a>
        @endcan
    </div>

    <div class="bento-grid dashboard-metrics">
        <article class="card bento-card">
            <div class="card-body">
                <div class="bento-icon bg-primary-light mb-3"><i class="bi bi-box-seam text-primary"></i></div>
                <h3 class="mb-1 fw-bold">{{ number_format($shipmentCount) }}</h3>
                <p class="text-muted mb-0 small">Total shipments</p>
            </div>
        </article>
        <article class="card bento-card">
            <div class="card-body">
                <div class="bento-icon bg-warning-light mb-3"><i class="bi bi-truck text-warning"></i></div>
                <h3 class="mb-1 fw-bold">{{ number_format($inTransitCount) }}</h3>
                <p class="text-muted mb-0 small">In transit</p>
            </div>
        </article>
        <article class="card bento-card">
            <div class="card-body">
                <div class="bento-icon bg-info-light mb-3"><i class="bi bi-receipt text-info"></i></div>
                <h3 class="mb-1 fw-bold">{{ number_format($invoiceCount) }}</h3>
                <p class="text-muted mb-0 small">Invoices issued</p>
            </div>
        </article>
        <article class="card bento-card">
            <div class="card-body">
                <div class="bento-icon bg-success-light mb-3"><i class="bi bi-currency-exchange text-success"></i></div>
                <h3 class="mb-1 fw-bold">RM {{ number_format((float) $outstandingTotal, 2) }}</h3>
                <p class="text-muted mb-0 small">Outstanding invoices</p>
            </div>
        </article>
    </div>

    <div class="bento-grid dashboard-charts">
                <section class="card bento-card bento-wide">
                    <div class="card-header">
                        <h2 class="card-title mb-0">Shipment &amp; invoice activity</h2>
                        <p class="card-subtitle mb-0 mt-1">Shipments created and invoice value issued over the last six months.</p>
                    </div>
                    <div class="card-body">
                        <div id="operationsActivityChart" role="img" aria-label="Monthly shipment and invoice activity chart"></div>
                    </div>
                </section>
                <section class="card bento-card">
                    <div class="card-header">
                        <h2 class="card-title mb-0">Shipments by status</h2>
                        <p class="card-subtitle mb-0 mt-1">Current operational distribution.</p>
                    </div>
                    <div class="card-body">
                        <div id="shipmentStatusChart" role="img" aria-label="Shipments grouped by status"></div>
                    </div>
                </section>
    </div>

    <div class="bento-grid dashboard-tables">
        <section class="card bento-card bento-full">
            <div class="card-header d-flex align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="card-title mb-0">Recent shipments</h2>
                    <p class="card-subtitle mb-0 mt-1">Latest movement across your shipment book.</p>
                </div>
                @can('view shipments')
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('shipments.index') }}">All shipments <i class="bi bi-arrow-up-right ms-1"></i></a>
                @endcan
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>HOUSE B/L</th><th>MBL</th><th>CONSIGNEE</th><th>ORIGIN / POL</th><th>ETA</th><th>STATUS</th></tr></thead>
                        <tbody>
                        @forelse ($recentShipments as $shipment)
                            @php($statusVariant = ['in_transit' => 'warning', 'arrived' => 'info', 'delivered' => 'success', 'delayed' => 'danger'][$shipment->status] ?? 'secondary')
                            <tr>
                                <td class="fw-semibold">{{ $shipment->house_bl_number }}</td>
                                <td>{{ $shipment->mbl_number }}</td>
                                <td>{{ $shipment->consignee }}</td>
                                <td>{{ $shipment->origin }} <i class="bi bi-arrow-right mx-1 text-muted"></i> {{ $shipment->port_of_loading }}</td>
                                <td>{{ $shipment->eta?->format('d M Y') ?? '—' }}</td>
                                <td><span class="badge badge-soft-{{ $statusVariant }} status-badge">{{ str_replace('_', ' ', $shipment->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty-state"><i class="bi bi-box-seam"></i><strong>No shipments yet</strong><span>Add your first shipment to see it here.</span></div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <section class="card bento-card bento-full">
            <div class="card-header d-flex align-items-center justify-content-between gap-2">
                <div>
                    <h2 class="card-title mb-0">Recent invoices</h2>
                    <p class="card-subtitle mb-0 mt-1">GST, tax, payment, and debit documents.</p>
                </div>
                @can('view invoices')
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('invoices.index') }}">All invoices <i class="bi bi-arrow-up-right ms-1"></i></a>
                @endcan
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead><tr><th>INVOICE</th><th>TYPE</th><th>BILL TO</th><th>ISSUED</th><th>TOTAL</th><th>STATUS</th></tr></thead>
                        <tbody>
                        @forelse ($recentInvoices as $invoice)
                            @php($statusVariant = ['unpaid' => 'warning', 'overdue' => 'danger', 'paid' => 'success'][$invoice->effective_status] ?? 'secondary')
                            <tr>
                                <td class="fw-semibold">{{ $invoice->invoice_number }}</td>
                                <td>{{ \App\Models\Invoice::TYPES[$invoice->type] ?? $invoice->type }}</td>
                                <td>{{ $invoice->bill_to }}</td>
                                <td>{{ $invoice->issue_date->format('d M Y') }}</td>
                                <td class="amount-cell">RM {{ number_format((float) $invoice->total, 2) }}</td>
                                <td><span class="badge badge-soft-{{ $statusVariant }} status-badge">{{ $invoice->effective_status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6"><div class="empty-state"><i class="bi bi-receipt"></i><strong>No invoices yet</strong><span>Create your first invoice to see it here.</span></div></td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('easyadmin/content/vendors/apexcharts/apexcharts.min.js') }}"></script>
<script>
    const activityData = {{ \Illuminate\Support\Js::from($activityChart) }};
    const statusData = {{ \Illuminate\Support\Js::from($shipmentStatusCounts) }};
    const chartColors = { blue: '#3b82f6', green: '#22c55e', amber: '#f59e0b', violet: '#8b5cf6', red: '#ef4444', cyan: '#06b6d4' };
    const currencyFormat = value => new Intl.NumberFormat('en-MY', {
        style: 'currency',
        currency: 'MYR',
        maximumFractionDigits: 0
    }).format(value);

    new ApexCharts(document.querySelector('#operationsActivityChart'), {
        series: [
            { name: 'Shipments', type: 'column', data: activityData.shipments },
            { name: 'Invoice value', type: 'line', data: activityData.invoiceTotals }
        ],
        chart: { height: 320, type: 'line', toolbar: { show: false }, fontFamily: 'Inter, sans-serif' },
        colors: [chartColors.blue, chartColors.green],
        stroke: { width: [0, 3], curve: 'smooth' },
        plotOptions: { bar: { columnWidth: '42%', borderRadius: 4 } },
        dataLabels: { enabled: false },
        xaxis: { categories: activityData.labels },
        yaxis: [
            { title: { text: 'Shipments' }, min: 0, forceNiceScale: true },
            { opposite: true, title: { text: 'Invoice value (RM)' }, labels: { formatter: currencyFormat } }
        ],
        tooltip: { shared: true, y: [{ formatter: value => `${value} shipments` }, { formatter: currencyFormat }] },
        legend: { position: 'top', horizontalAlign: 'right' },
        grid: { borderColor: 'var(--border-color-light)' },
        noData: { text: 'No activity recorded in this period' }
    }).render();

    const statusEntries = Object.entries(statusData);
    new ApexCharts(document.querySelector('#shipmentStatusChart'), {
        series: statusEntries.map(([, count]) => Number(count)),
        labels: statusEntries.map(([status]) => status.replaceAll('_', ' ')),
        chart: { type: 'donut', height: 320, fontFamily: 'Inter, sans-serif' },
        colors: [chartColors.blue, chartColors.green, chartColors.amber, chartColors.red, chartColors.violet, chartColors.cyan],
        legend: { position: 'bottom' },
        dataLabels: { enabled: true },
        noData: { text: 'No shipments recorded yet' },
        plotOptions: { pie: { donut: { size: '68%' } } }
    }).render();
</script>
@endpush
