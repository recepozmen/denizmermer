<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\StockItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $query = StockItem::query();
        if ($q = $request->input('q')) {
            $query->where(fn ($sub) => $sub->where('name', 'like', "%{$q}%")->orWhere('stone_type', 'like', "%{$q}%")->orWhere('supplier', 'like', "%{$q}%"));
        }
        if ($request->input('filter') === 'low') {
            $query->whereColumn('available_sqm', '<=', 'min_quantity');
        } elseif ($request->input('filter') === 'remnant') {
            $query->where('is_remnant', true);
        }

        $items = $query->orderByDesc('is_active')->latest()->paginate(20)->withQueryString();
        $lowStockCount = StockItem::where('is_active', true)->whereColumn('available_sqm', '<=', 'min_quantity')->count();
        $remnantCount = StockItem::where('is_active', true)->where('is_remnant', true)->count();
        $recentMovements = StockMovement::with(['stockItem', 'workOrder', 'creator'])->latest()->limit(15)->get();

        return view('admin.stock.index', compact('items', 'lowStockCount', 'remnantCount', 'recentMovements'));
    }

    public function create()
    {
        return view('admin.stock.form', ['item' => new StockItem(['is_active' => true])]);
    }

    public function store(Request $request)
    {
        $data = $this->validateStock($request);
        $item = StockItem::create($data);

        if ($item->available_sqm > 0) {
            StockMovement::create([
                'stock_item_id' => $item->id,
                'type' => 'in',
                'quantity' => $item->quantity,
                'sqm' => $item->available_sqm,
                'reason' => 'İlk stok girişi',
                'created_by' => Auth::id(),
            ]);
        }

        ActivityLog::record('stock_created', $item);
        return redirect()->route('admin.stock.index')->with('success', 'Stok kalemi eklendi.');
    }

    public function edit(StockItem $stock)
    {
        return view('admin.stock.form', ['item' => $stock]);
    }

    public function update(Request $request, StockItem $stock)
    {
        $data = $this->validateStock($request);
        $stock->update($data);
        ActivityLog::record('stock_updated', $stock);
        return redirect()->route('admin.stock.index')->with('success', 'Stok kalemi güncellendi.');
    }

    public function destroy(StockItem $stock)
    {
        ActivityLog::record('stock_deleted', $stock);
        $stock->delete();
        return redirect()->route('admin.stock.index')->with('success', 'Stok kalemi silindi.');
    }

    public function addMovement(Request $request, StockItem $stock)
    {
        $data = $request->validate([
            'type' => ['required', 'in:in,out,adjustment,waste'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'sqm' => ['required', 'numeric', 'min:0.01'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($stock, $data) {
            $stock = StockItem::lockForUpdate()->findOrFail($stock->id);
            if ($data['type'] === 'in') {
                $stock->available_sqm += $data['sqm'];
                $stock->total_sqm += $data['sqm'];
                $stock->quantity += (int) $data['quantity'];
            } elseif (in_array($data['type'], ['out', 'waste'])) {
                $stock->available_sqm = max(0, $stock->available_sqm - $data['sqm']);
                $stock->quantity = max(0, $stock->quantity - (int) $data['quantity']);
            } else {
                $stock->available_sqm = $data['sqm'];
                $stock->quantity = (int) $data['quantity'];
            }
            $stock->save();

            StockMovement::create([
                'stock_item_id' => $stock->id,
                'type' => $data['type'],
                'quantity' => $data['quantity'],
                'sqm' => $data['sqm'],
                'reason' => $data['reason'] ?? 'Manuel stok hareketi',
                'created_by' => Auth::id(),
            ]);
        });

        return back()->with('success', 'Stok hareketi kaydedildi.');
    }

    private function validateStock(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'stone_type' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:100'],
            'thickness' => ['nullable', 'string', 'max:50'],
            'width' => ['nullable', 'numeric', 'min:0'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'total_sqm' => ['required', 'numeric', 'min:0'],
            'available_sqm' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'cost_price' => ['nullable', 'numeric', 'min:0'],
            'sale_price' => ['nullable', 'numeric', 'min:0'],
            'supplier' => ['nullable', 'string', 'max:150'],
            'location' => ['nullable', 'string', 'max:120'],
            'parent_material' => ['nullable', 'string', 'max:150'],
            'min_quantity' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $data['is_remnant'] = $request->boolean('is_remnant');
        $data['is_active'] = $request->boolean('is_active', true);
        $data['min_quantity'] = $data['min_quantity'] ?? 0;
        return $data;
    }
}
