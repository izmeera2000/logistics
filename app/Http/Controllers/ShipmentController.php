<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ShipmentController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = $request->query('status');

        $shipments = Shipment::query()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('mbl_number', 'like', "%{$search}%")
                    ->orWhere('house_bl_number', 'like', "%{$search}%")
                    ->orWhere('consignee', 'like', "%{$search}%")
                    ->orWhere('carrier', 'like', "%{$search}%");
            }))
            ->when(in_array($status, ['in_transit', 'arrived', 'delivered', 'delayed'], true), fn ($query) => $query->where('status', $status))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('shipments.index', compact('shipments', 'search', 'status'));
    }

    public function create(): View
    {
        return view('shipments.form', ['shipment' => new Shipment]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data, $request): void {
            $shipment = Shipment::create($data);
            $shipment->events()->create([
                'user_id' => $request->user()->id,
                'status' => $shipment->status,
                'location' => $shipment->origin,
                'description' => 'Shipment record created.',
                'occurred_at' => now(),
            ]);
        });

        return redirect()->route('shipments.index')->with('success', 'Shipment created.');
    }

    public function edit(Shipment $shipment): View
    {
        return view('shipments.form', compact('shipment'));
    }

    public function show(Shipment $shipment): View
    {
        $shipment->load(['events.user', 'invoices']);

        return view('shipments.show', compact('shipment'));
    }

    public function update(Request $request, Shipment $shipment): RedirectResponse
    {
        $data = $this->validated($request, $shipment);
        $previousStatus = $shipment->status;

        DB::transaction(function () use ($shipment, $data, $previousStatus, $request): void {
            $shipment->update($data);

            if ($previousStatus !== $shipment->status) {
                $shipment->events()->create([
                    'user_id' => $request->user()->id,
                    'status' => $shipment->status,
                    'location' => $shipment->port_of_loading,
                    'description' => 'Status changed from '.str_replace('_', ' ', $previousStatus).' to '.str_replace('_', ' ', $shipment->status).'.',
                    'occurred_at' => now(),
                ]);
            }
        });

        return redirect()->route('shipments.index')->with('success', 'Shipment updated.');
    }

    public function storeEvent(Request $request, Shipment $shipment): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['in_transit', 'arrived', 'delivered', 'delayed'])],
            'location' => ['nullable', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'occurred_at' => ['required', 'date', 'before_or_equal:now'],
        ]);

        DB::transaction(function () use ($shipment, $data, $request): void {
            $shipment->events()->create([
                ...$data,
                'user_id' => $request->user()->id,
            ]);

            $latestEvent = $shipment->events()
                ->orderByDesc('occurred_at')
                ->orderByDesc('id')
                ->firstOrFail();
            $shipment->update(['status' => $latestEvent->status]);
        });

        return redirect()->route('shipments.show', $shipment)->with('success', 'Shipment milestone recorded.');
    }

    public function destroy(Shipment $shipment): RedirectResponse
    {
        $shipment->delete();

        return redirect()->route('shipments.index')->with('success', 'Shipment deleted.');
    }

    private function validated(Request $request, ?Shipment $shipment = null): array
    {
        return $request->validate([
            'mbl_number' => ['required', 'string', 'max:80'],
            'house_bl_number' => ['required', 'string', 'max:80', Rule::unique('shipments', 'house_bl_number')->ignore($shipment)],
            'port_of_loading' => ['required', 'string', 'max:160'],
            'origin' => ['required', 'string', 'max:160'],
            'eta' => ['nullable', 'date', 'after_or_equal:etd'],
            'etd' => ['nullable', 'date'],
            'product_description' => ['required', 'string', 'max:5000'],
            'carrier' => ['nullable', 'string', 'max:160'],
            'warehouse' => ['nullable', 'string', 'max:160'],
            'warehouse_address' => ['nullable', 'string', 'max:2000'],
            'transporter' => ['nullable', 'string', 'max:160'],
            'consignee' => ['required', 'string', 'max:160'],
            'status' => ['required', Rule::in(['in_transit', 'arrived', 'delivered', 'delayed'])],
        ]);
    }
}
