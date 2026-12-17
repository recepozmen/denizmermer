<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Customer;
use App\Models\CustomerFile;
use App\Models\CustomerNote;
use App\Models\QuoteRequest;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CrmController extends Controller
{
    public const STATUSES = [
        'new'       => 'Yeni Talep',
        'contacted' => 'Görüşüldü',
        'surveyed'  => 'Keşif ve Ölçü',
        'quoted'    => 'Teklif Verildi',
        'confirmed' => 'Satış Onaylandı',
        'completed' => 'Tamamlandı',
        'rejected'  => 'Olumsuz',
    ];

    public function index(Request $request)
    {
        $query = Customer::with('assignedTo');
        if ($q = $request->input('q')) {
            $query->where(fn ($sub) => $sub
                ->where('first_name', 'like', "%{$q}%")
                ->orWhere('last_name', 'like', "%{$q}%")
                ->orWhere('phone', 'like', "%{$q}%")
                ->orWhere('service_interest', 'like', "%{$q}%"));
        }
        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $customers = $query->latest()->paginate(20)->withQueryString();
        $statuses = self::STATUSES;
        $unreadRequests = QuoteRequest::where('is_read', false)->count();
        $unreadMessages = ContactMessage::where('is_read', false)->count();

        return view('admin.crm.index', compact('customers', 'statuses', 'unreadRequests', 'unreadMessages'));
    }

    public function kanban()
    {
        $statuses = self::STATUSES;
        $customersByStatus = [];
        foreach (array_keys($statuses) as $st) {
            $customersByStatus[$st] = Customer::where('status', $st)->with('assignedTo')->latest()->get();
        }
        return view('admin.crm.kanban', compact('statuses', 'customersByStatus'));
    }

    public function updateStatus(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUSES))],
        ]);

        $customer = Customer::findOrFail($data['customer_id']);
        $oldStatus = $customer->status;
        $customer->update([
            'status' => $data['status'],
            'last_contact_at' => now(),
        ]);

        CustomerNote::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'type' => 'note',
            'content' => 'Müşteri durumu değiştirildi: ' . (self::STATUSES[$oldStatus] ?? $oldStatus) . ' → ' . (self::STATUSES[$data['status']] ?? $data['status']),
        ]);

        ActivityLog::record('customer_status_updated', $customer, ['status' => $oldStatus], ['status' => $data['status']]);

        return response()->json(['status' => 'ok', 'label' => $customer->status_label]);
    }

    public function create()
    {
        $services = Service::orderBy('sort_order')->get();
        $staff = User::where('is_active', true)->get();
        $statuses = self::STATUSES;
        return view('admin.crm.form', [
            'customer' => new Customer(['status' => 'new', 'city' => 'Hatay', 'district' => 'Dörtyol']),
            'services' => $services,
            'staff' => $staff,
            'statuses' => $statuses,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCustomer($request);
        $customer = Customer::create($data);
        ActivityLog::record('customer_created', $customer);
        return redirect()->route('admin.crm.show', $customer)->with('success', 'Müşteri kartı oluşturuldu.');
    }

    public function show(Customer $customer)
    {
        $customer->load(['notes_history.user', 'files', 'quotes', 'orders.workOrders', 'transactions', 'appointments', 'assignedTo']);
        $statuses = self::STATUSES;
        return view('admin.crm.show', compact('customer', 'statuses'));
    }

    public function edit(Customer $customer)
    {
        $services = Service::orderBy('sort_order')->get();
        $staff = User::where('is_active', true)->get();
        $statuses = self::STATUSES;
        return view('admin.crm.form', compact('customer', 'services', 'staff', 'statuses'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $this->validateCustomer($request);
        $customer->update($data);
        ActivityLog::record('customer_updated', $customer);
        return redirect()->route('admin.crm.show', $customer)->with('success', 'Müşteri bilgileri güncellendi.');
    }

    public function destroy(Customer $customer)
    {
        ActivityLog::record('customer_deleted', $customer);
        $customer->delete();
        return redirect()->route('admin.crm.index')->with('success', 'Müşteri kaydı silindi.');
    }

    public function addNote(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'type' => ['required', 'in:note,call,visit,whatsapp,email'],
            'content' => ['required', 'string', 'max:2000'],
        ]);

        CustomerNote::create([
            'customer_id' => $customer->id,
            'user_id' => Auth::id(),
            'type' => $data['type'],
            'content' => $data['content'],
        ]);

        $customer->update(['last_contact_at' => now()]);

        return back()->with('success', 'Görüşme kaydı eklendi.');
    }

    public function uploadFile(Request $request, Customer $customer)
    {
        $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf,doc,docx', 'max:10240'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $file = $request->file('file');
        $path = $file->store('customers/' . $customer->id, 'local');
        abort_unless($path, 500, 'Müşteri dosyası kaydedilemedi.');

        CustomerFile::create([
            'customer_id' => $customer->id,
            'name' => $file->getClientOriginalName(),
            'path' => $path,
            'type' => $file->getMimeType(),
            'size' => $file->getSize(),
            'description' => $request->input('description'),
        ]);

        return back()->with('success', 'Dosya müşteri kartına eklendi.');
    }

    public function deleteFile(CustomerFile $file)
    {
        if (Storage::disk('local')->exists($file->path)) {
            Storage::disk('local')->delete($file->path);
        }
        if (Storage::disk('public')->exists($file->path)) {
            Storage::disk('public')->delete($file->path);
        }
        $file->delete();
        return back()->with('success', 'Dosya silindi.');
    }

    public function requests()
    {
        $requests = QuoteRequest::with('customer')->latest()->paginate(20);
        return view('admin.crm.requests', compact('requests'));
    }

    public function markRequestRead(QuoteRequest $quoteRequest)
    {
        $quoteRequest->update(['is_read' => true]);
        return back()->with('success', 'Talep okundu olarak işaretlendi.');
    }

    public function messages()
    {
        $messages = ContactMessage::with('customer')->latest()->paginate(20);
        return view('admin.crm.messages', compact('messages'));
    }

    public function markMessageRead(ContactMessage $contactMessage)
    {
        $contactMessage->update(['is_read' => true]);
        return back()->with('success', 'Mesaj okundu olarak işaretlendi.');
    }

    private function validateCustomer(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:120'],
            'address' => ['nullable', 'string', 'max:500'],
            'city' => ['nullable', 'string', 'max:80'],
            'district' => ['nullable', 'string', 'max:80'],
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUSES))],
            'source' => ['nullable', 'string', 'max:100'],
            'service_interest' => ['nullable', 'string', 'max:150'],
            'measurement_notes' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'assigned_to' => ['nullable', 'exists:users,id'],
        ]);
    }
}
