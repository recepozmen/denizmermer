<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index(Request $request)
    {
        $view = $request->input('view', 'month'); // month, week, day
        $view = in_array($view, ['month', 'week', 'day'], true) ? $view : 'month';
        try { $date = Carbon::parse($request->input('date', now()->toDateString())); }
        catch (\Throwable $e) { $date = now(); }

        if ($view === 'day') {
            $rangeStart = $date->copy()->startOfDay();
            $rangeEnd = $date->copy()->endOfDay();
        } elseif ($view === 'week') {
            $rangeStart = $date->copy()->startOfWeek();
            $rangeEnd = $date->copy()->endOfWeek();
        } else {
            $rangeStart = $date->copy()->startOfMonth()->startOfWeek();
            $rangeEnd = $date->copy()->endOfMonth()->endOfWeek();
        }

        $appointments = Appointment::with(['customer', 'order', 'assignedTo'])
            ->whereBetween('start_at', [$rangeStart, $rangeEnd])
            ->orderBy('start_at')
            ->get();

        $overdueAppointments = Appointment::with('customer')
            ->where('status', 'pending')
            ->where('start_at', '<', now())
            ->orderBy('start_at')
            ->get();

        $customers = Customer::orderBy('first_name')->get();
        $orders = Order::with('customer')->where('status', '!=', 'cancelled')->latest()->get();
        $staff = User::where('is_active', true)->get();
        $types = Appointment::types();

        return view('admin.calendar.index', compact(
            'view',
            'date',
            'rangeStart',
            'rangeEnd',
            'appointments',
            'overdueAppointments',
            'customers',
            'orders',
            'staff',
            'types'
        ));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:' . implode(',', array_keys(Appointment::types()))],
            'customer_id' => ['nullable', 'exists:customers,id'],
            'order_id' => ['nullable', 'exists:orders,id'],
            'assigned_to' => ['nullable', 'exists:users,id'],
            'start_at' => ['required', 'date'],
            'end_at' => ['nullable', 'date', 'after_or_equal:start_at'],
            'description' => ['nullable', 'string'],
            'color' => ['nullable', 'string', 'max:20'],
        ]);

        $appointment = Appointment::create($data + ['status' => 'pending']);
        ActivityLog::record('appointment_created', $appointment);
        return back()->with('success', 'Randevu / hatırlatma takvime eklendi.');
    }

    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,completed,cancelled'],
            'title' => ['nullable', 'string', 'max:255'],
            'start_at' => ['nullable', 'date'],
            'description' => ['nullable', 'string'],
        ]);

        $appointment->update(array_filter($data, fn ($v) => $v !== null));
        return back()->with('success', 'Takvim kaydı güncellendi.');
    }

    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return back()->with('success', 'Randevu silindi.');
    }
}
