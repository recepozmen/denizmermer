<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\StockItem;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\WorkOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public const ORDER_STATUSES = [
        'confirmed'    => 'Sipariş Onaylandı',
        'measured'     => 'Ölçü Alındı',
        'in_progress'  => 'Kesim ve Üretim',
        'ready'        => 'Montaja Hazır',
        'installation' => 'Montajda',
        'completed'    => 'Tamamlandı',
        'cancelled'    => 'İptal Edildi',
    ];

    public function index(Request $request)
    {
        $query = Order::with(['customer', 'service', 'workOrders']);
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }
        if ($request->boolean('overdue')) { $query->overdue(); }
        $orders = $query->latest()->paginate(20)->withQueryString();
        $statuses = self::ORDER_STATUSES;
        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load(['customer', 'quote', 'service', 'workOrders.assignedTo', 'workOrders.stockMovements.stockItem', 'transactions.category']);
        $statuses = self::ORDER_STATUSES;
        $workOrderStatuses = WorkOrder::statuses();
        $staff = User::where('is_active', true)->get();
        $stockItems = StockItem::where('is_active', true)->where('available_sqm', '>', 0)->orderBy('name')->get();

        // İş bazlı maliyet hesaplama (İş emri maliyeti + siparişe bağlı giderler)
        $workOrderCost = $order->workOrders->sum('cost');
        $linkedExpenses = $order->transactions->where('type', 'expense')->sum('amount');
        $totalJobCost = $workOrderCost + $linkedExpenses;
        $estimatedProfit = (float) $order->total_amount - (float) $totalJobCost;

        return view('admin.orders.show', compact(
            'order',
            'statuses',
            'workOrderStatuses',
            'staff',
            'stockItems',
            'workOrderCost',
            'linkedExpenses',
            'totalJobCost',
            'estimatedProfit'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(self::ORDER_STATUSES))],
            'delivery_date' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:500'],
            'notes' => ['nullable', 'string'],
        ]);

        $order->update($data);

        if ($order->customer) {
            if ($data['status'] === 'completed') {
                $order->customer->update(['status' => 'completed']);
            }
            $totalSales = $order->customer->orders()->where('status', '!=', 'cancelled')->sum('total_amount');
            $order->customer->update(['total_sales' => $totalSales]);
        }

        ActivityLog::record('order_updated', $order);
        return back()->with('success', 'Sipariş güncellendi.');
    }

    public function destroy(Order $order)
    {
        ActivityLog::record('order_deleted', $order);
        $customer = $order->customer;
        $order->delete();

        if ($customer) {
            $customer->update([
                'total_sales' => $customer->orders()->where('status', '!=', 'cancelled')->sum('total_amount'),
                'total_paid' => $customer->orders()->where('status', '!=', 'cancelled')->sum('paid_amount'),
            ]);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Sipariş silindi.');
    }

    public function createWorkOrder(Request $request, Order $order)
    {
        $data = $request->validate([
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'technical_notes' => ['nullable', 'string'],
        ]);

        $wo = WorkOrder::create([
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'assigned_to' => $data['assigned_to'] ?? Auth::id(),
            'status' => 'confirmed',
            'items' => $order->quote?->items ?? [],
            'cost' => $data['cost'] ?? 0,
            'due_date' => $data['due_date'] ?? $order->delivery_date,
            'technical_notes' => $data['technical_notes'] ?? null,
        ]);

        ActivityLog::record('work_order_created', $wo);
        return back()->with('success', 'Yeni iş emri oluşturuldu: ' . $wo->work_order_number);
    }

    public function updateWorkOrder(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_keys(WorkOrder::statuses()))],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'due_date' => ['nullable', 'date'],
            'cost' => ['nullable', 'numeric', 'min:0'],
            'technical_notes' => ['nullable', 'string'],
            'measurements_text' => ['nullable', 'string'],
            'photos.*' => ['nullable', 'image', 'max:4096'],
        ]);

        $images = $workOrder->images ?? [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $path = $file->store('work-orders/' . $workOrder->id, 'local');
                abort_unless($path, 500, 'İş emri görseli kaydedilemedi.');
                $images[] = '/storage/' . $path;
            }
        }

        $measurements = $workOrder->measurements ?? [];
        if ($request->filled('measurements_text')) {
            $measurements['detay'] = $request->input('measurements_text');
        }

        $workOrder->update([
            'status' => $data['status'],
            'assigned_to' => $data['assigned_to'] ?? $workOrder->assigned_to,
            'due_date' => $data['due_date'] ?? $workOrder->due_date,
            'cost' => $data['cost'] ?? $workOrder->cost,
            'technical_notes' => $data['technical_notes'] ?? $workOrder->technical_notes,
            'measurements' => $measurements,
            'images' => $images,
            'completed_at' => $data['status'] === 'completed' ? now()->toDateString() : $workOrder->completed_at,
        ]);

        ActivityLog::record('work_order_updated', $workOrder);
        return back()->with('success', 'İş emri güncellendi.');
    }

    public function deductStock(Request $request, WorkOrder $workOrder)
    {
        $data = $request->validate([
            'stock_item_id' => ['required', 'exists:stock_items,id'],
            'sqm' => ['required', 'numeric', 'min:0.01'],
            'quantity' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $workOrder) {
            $stock = StockItem::lockForUpdate()->findOrFail($data['stock_item_id']);
            $sqmUsed = min((float) $stock->available_sqm, (float) $data['sqm']);

            $stock->update([
                'available_sqm' => max(0, (float) $stock->available_sqm - $sqmUsed),
                'quantity' => max(0, (int) $stock->quantity - (int) ($data['quantity'] ?? 0)),
            ]);

            StockMovement::create([
                'stock_item_id' => $stock->id,
                'type' => 'out',
                'quantity' => (float) ($data['quantity'] ?? 0),
                'sqm' => $sqmUsed,
                'reason' => 'İş Emri Kullanımı (' . $workOrder->work_order_number . ')',
                'work_order_id' => $workOrder->id,
                'created_by' => Auth::id(),
                'notes' => $data['notes'] ?? null,
            ]);

            // Malzeme alış maliyetini iş emri maliyetine ekle
            if ($stock->cost_price > 0) {
                $materialCost = round($sqmUsed * (float) $stock->cost_price, 2);
                $workOrder->increment('cost', $materialCost);
            }
        });

        return back()->with('success', 'Malzeme stoktan düşüldü ve iş emri maliyetine işlendi.');
    }
}
