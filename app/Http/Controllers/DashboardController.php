<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Shipment;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $periods = collect(range(5, 0))
            ->map(fn (int $monthsAgo) => Carbon::now()->startOfMonth()->subMonths($monthsAgo));
        $start = $periods->first()->toDateString();
        $end = Carbon::now()->endOfMonth()->toDateTimeString();
        $shipmentsByMonth = Shipment::query()
            ->whereBetween('created_at', [$periods->first()->toDateTimeString(), $end])
            ->get(['created_at'])
            ->groupBy(fn (Shipment $shipment) => $shipment->created_at->format('Y-m'));
        $invoiceTotalsByMonth = Invoice::query()
            ->whereBetween('issue_date', [$start, $end])
            ->get(['issue_date', 'total'])
            ->groupBy(fn (Invoice $invoice) => $invoice->issue_date->format('Y-m'));
        $months = $periods->map(fn (Carbon $month) => $month->format('Y-m'));

        return view('dashboard', [
            'shipmentCount' => Shipment::count(),
            'inTransitCount' => Shipment::where('status', 'in_transit')->count(),
            'invoiceCount' => Invoice::count(),
            'outstandingTotal' => Invoice::whereIn('status', ['unpaid', 'overdue'])->sum('total'),
            'recentShipments' => Shipment::latest()->orderByDesc('id')->limit(5)->get(),
            'recentInvoices' => Invoice::with('shipment')->latest()->orderByDesc('id')->limit(5)->get(),
            'shipmentStatusCounts' => Shipment::query()
                ->selectRaw('status, COUNT(*) as total')
                ->groupBy('status')
                ->pluck('total', 'status'),
            'activityChart' => [
                'labels' => $periods->map(fn (Carbon $month) => $month->format('M Y'))->values(),
                'shipments' => $months->map(fn (string $month) => $shipmentsByMonth->get($month, collect())->count())->values(),
                'invoiceTotals' => $months->map(fn (string $month) => round((float) $invoiceTotalsByMonth->get($month, collect())->sum('total'), 2))->values(),
            ],
        ]);
    }
}
