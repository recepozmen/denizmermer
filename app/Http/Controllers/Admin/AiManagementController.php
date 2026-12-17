<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\AiGeneration;
use App\Models\SiteSetting;
use App\Services\GeminiImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class AiManagementController extends Controller
{
    public function __construct(private GeminiImageService $gemini)
    {
    }

    public function index(Request $request)
    {
        $apiConfigured = $this->gemini->isConfigured();
        $activeModel = $this->gemini->getActiveModel();
        $envModel = config('services.gemini.image_model', 'gemini-3.1-flash-lite-image');

        $totalRequests = AiGeneration::count();
        $successCount = AiGeneration::where('status', 'success')->count();
        $failedCount = AiGeneration::where('status', 'failed')->count();

        $todayCount = AiGeneration::whereDate('created_at', today())->quotaUsed()->count();
        $monthCount = AiGeneration::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->quotaUsed()
            ->count();

        $estimatedCostUsd = (float) AiGeneration::quotaUsed()->sum('estimated_cost_usd');
        $monthCostUsd = (float) AiGeneration::quotaUsed()
            ->whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->sum('estimated_cost_usd');

        $topStones = AiGeneration::select('product_name', DB::raw('count(*) as total'))
            ->groupBy('product_name')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $latestGeneration = AiGeneration::latest('id')->first();
        $recentGenerations = AiGeneration::with('product')->when(in_array($request->input('status'), ['success','failed','pending'], true), fn($q) => $q->where('status', $request->input('status')))->latest('id')->paginate(20)->withQueryString();

        $settings = [
            'ai_enabled' => (bool) SiteSetting::getValue('ai_enabled', true),
            'ai_user_daily_limit' => (int) SiteSetting::getValue('ai_user_daily_limit', 3),
            'ai_daily_limit' => (int) SiteSetting::getValue('ai_daily_limit', 100),
            'ai_monthly_limit' => (int) SiteSetting::getValue('ai_monthly_limit', 1000),
            'ai_retention_hours' => (int) SiteSetting::getValue('ai_retention_hours', 24),
            'ai_estimated_cost_usd' => (float) SiteSetting::getValue('ai_estimated_cost_usd', 0.039),
            'ai_model_override' => (string) SiteSetting::getValue('ai_model_override', ''),
        ];

        $pendingCleanupCount = AiGeneration::expiredUnclaimed()->count();

        return view('admin.ai.index', compact(
            'apiConfigured',
            'activeModel',
            'envModel',
            'totalRequests',
            'successCount',
            'failedCount',
            'todayCount',
            'monthCount',
            'estimatedCostUsd',
            'monthCostUsd',
            'topStones',
            'recentGenerations',
            'latestGeneration',
            'settings',
            'pendingCleanupCount'
        ));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'ai_user_daily_limit' => ['required', 'integer', 'min:1', 'max:100'],
            'ai_daily_limit' => ['required', 'integer', 'min:1', 'max:10000'],
            'ai_monthly_limit' => ['required', 'integer', 'min:1', 'max:100000'],
            'ai_retention_hours' => ['required', 'integer', 'min:1', 'max:720'],
            'ai_estimated_cost_usd' => ['required', 'numeric', 'min:0', 'max:10'],
            'ai_model_override' => ['nullable', 'string', 'max:120'],
        ]);

        SiteSetting::setValue('ai_enabled', $request->boolean('ai_enabled') ? '1' : '0');
        SiteSetting::setValue('ai_user_daily_limit', (string) $data['ai_user_daily_limit']);
        SiteSetting::setValue('ai_daily_limit', (string) $data['ai_daily_limit']);
        SiteSetting::setValue('ai_monthly_limit', (string) $data['ai_monthly_limit']);
        SiteSetting::setValue('ai_retention_hours', (string) $data['ai_retention_hours']);
        SiteSetting::setValue('ai_estimated_cost_usd', (string) $data['ai_estimated_cost_usd']);
        SiteSetting::setValue('ai_model_override', trim((string) ($data['ai_model_override'] ?? '')));

        ActivityLog::record('ai_settings_updated', null, null, $data + ['ai_enabled' => $request->boolean('ai_enabled')]);

        return back()->with('success', 'Yapay Zekâ modül ayarları güncellendi.');
    }

    public function testConnection()
    {
        $result = $this->gemini->testConnection();
        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function runCleanup(Request $request)
    {
        $force = $request->boolean('force');
        Artisan::call('ai:cleanup', $force ? ['--force' => true] : []);
        $output = trim(Artisan::output());
        ActivityLog::record('ai_temp_cleanup_executed', null, null, ['force' => $force, 'output' => $output]);

        return back()->with('success', $output ?: 'Geçici görseller temizlendi.');
    }
}
