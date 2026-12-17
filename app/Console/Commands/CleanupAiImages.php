<?php

namespace App\Console\Commands;

use App\Models\AiGeneration;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupAiImages extends Command
{
    protected $signature = 'ai:cleanup {--force : Süresi dolmamış dahil tüm geçici yapay zekâ görsellerini temizle}';

    protected $description = 'Saklama süresi dolan geçici yapay zekâ mutfak fotoğraflarını ve çıktılarını siler.';

    public function handle(): int
    {
        $query = $this->option('force')
            ? AiGeneration::whereNull('cleaned_at')
            : AiGeneration::expiredUnclaimed();

        $records = $query->get();
        $deletedFiles = 0;

        foreach ($records as $record) {
            foreach ([$record->original_image_path, $record->mask_image_path, $record->generated_image_path] as $path) {
                if ($path && str_starts_with($path, 'ai-temp/')) {
                    $stillUsed = !$this->option('force') && AiGeneration::where('id', '!=', $record->id)->whereNull('cleaned_at')
                        ->where('expires_at', '>', now())->where(fn ($q) => $q->where('original_image_path', $path)->orWhere('mask_image_path', $path)->orWhere('generated_image_path', $path))->exists();
                    if (!$stillUsed) {
                        foreach (['local', 'public'] as $disk) {
                            if (Storage::disk($disk)->exists($path)) {
                                Storage::disk($disk)->delete($path);
                                $deletedFiles++;
                            }
                        }
                    }
                }
            }
            $record->update(['cleaned_at' => now()]);
        }

        $this->info("{$records->count()} kayıt temizlendi, {$deletedFiles} geçici görsel dosyası silindi.");
        return self::SUCCESS;
    }
}
