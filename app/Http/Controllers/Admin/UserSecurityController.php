<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Services\TotpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSecurityController extends Controller
{
    public function users()
    {
        $users = User::orderBy('id')->get();
        return view('admin.security.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:super_admin,owner,staff'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
            'is_active' => true,
        ]);

        ActivityLog::record('user_created', $user);
        return back()->with('success', 'Kullanıcı oluşturuldu.');
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:super_admin,owner,staff'],
            'is_active' => ['nullable', 'boolean'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $update = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? $user->phone,
            'role' => $data['role'],
            'is_active' => $request->boolean('is_active'),
        ];

        if (!empty($data['password'])) {
            $update['password'] = Hash::make($data['password']);
        }

        $user->update($update);
        ActivityLog::record('user_updated', $user);
        return back()->with('success', 'Kullanıcı güncellendi.');
    }

    public function destroyUser(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kendi hesabınızı silemezsiniz.');
        }
        ActivityLog::record('user_deleted', $user);
        $user->delete();
        return back()->with('success', 'Kullanıcı silindi.');
    }

    public function profile()
    {
        $user = Auth::user();
        $otpUri = $user->two_factor_secret
            ? TotpService::getOtpAuthUri('Dörtyol Mermer', $user->email, $user->two_factor_secret)
            : null;
        return view('admin.security.profile', compact('user', 'otpUri'));
    }

    public function enableTwoFactor()
    {
        $user = Auth::user();
        $secret = TotpService::generateSecret();
        $user->update([
            'two_factor_secret' => $secret,
            'two_factor_confirmed_at' => null,
        ]);
        return back()->with('success', '2FA gizli anahtarı oluşturuldu. Authenticator uygulamanıza ekleyip 6 haneli kodu onaylayın.');
    }

    public function confirmTwoFactor(Request $request)
    {
        $request->validate(['code' => ['required', 'digits:6']]);
        $user = Auth::user();

        if ($user->two_factor_secret && TotpService::verifyCode($user->two_factor_secret, $request->code)) {
            $user->update(['two_factor_confirmed_at' => now()]);
            $request->session()->put('2fa_verified', true);
            ActivityLog::record('2fa_enabled', $user);
            return back()->with('success', 'İki aşamalı doğrulama (2FA) başarıyla etkinleştirildi.');
        }

        return back()->withErrors(['code' => 'Doğrulama kodu eşleşmedi.']);
    }

    public function disableTwoFactor()
    {
        $user = Auth::user();
        $user->update([
            'two_factor_secret' => null,
            'two_factor_confirmed_at' => null,
        ]);
        ActivityLog::record('2fa_disabled', $user);
        return back()->with('success', 'İki aşamalı doğrulama devre dışı bırakıldı.');
    }

    public function logs()
    {
        $logs = ActivityLog::with('user')->latest()->paginate(30);
        return view('admin.security.logs', compact('logs'));
    }

    public function downloadBackup()
    {
        ActivityLog::record('database_backup_downloaded');
        $dbPath = database_path('database.sqlite');
        if (config('database.default') === 'sqlite' && file_exists($dbPath)) {
            return response()->download($dbPath, 'dortyol-mermer-yedek-' . date('Y-m-d-His') . '.sqlite');
        }

        // JSON fallback export for MySQL/other DBs
        $tables = ['site_settings', 'page_sections', 'services', 'products', 'projects', 'customers', 'quotes', 'orders', 'work_orders', 'transactions', 'stock_items', 'appointments'];
        $export = [];
        foreach ($tables as $t) {
            $export[$t] = DB::table($t)->get();
        }
        $json = json_encode($export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        return response($json, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => 'attachment; filename="dortyol-mermer-yedek-' . date('Y-m-d-His') . '.json"',
        ]);
    }
}
