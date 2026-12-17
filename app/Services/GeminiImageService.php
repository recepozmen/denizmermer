<?php

namespace App\Services;

use App\Models\Product;
use App\Models\SiteSetting;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GeminiImageService
{
    public function isConfigured(): bool
    {
        return trim((string) config('services.gemini.api_key')) !== '';
    }

    public function getActiveModel(): string
    {
        $override = trim((string) SiteSetting::getValue('ai_model_override', ''));
        return $override !== '' ? $override : (string) config('services.gemini.image_model', 'gemini-3.1-flash-lite-image');
    }

    public function testConnection(): array
    {
        if (!$this->isConfigured()) {
            return [
                'ok' => false,
                'message' => '.env dosyasında GEMINI_API_KEY tanımlı değil.',
            ];
        }

        $model = $this->getActiveModel();
        $endpoint = rtrim((string) config('services.gemini.endpoint'), '/');

        try {
            $response = $this->httpClient(15)->get("{$endpoint}/models/{$model}");

            if ($response->successful()) {
                return [
                    'ok' => true,
                    'message' => "Bağlantı başarılı ({$model} erişilebilir).",
                ];
            }

            $err = $response->json('error.message') ?? ('HTTP ' . $response->status());
            Log::warning('Gemini testConnection non-2xx response', [
                'model' => $model,
                'status' => $response->status(),
                'error' => $this->sanitizeLogText((string) $err),
            ]);
            return [
                'ok' => false,
                'message' => "API yanıt hatası (HTTP {$response->status()}): {$err}",
            ];
        } catch (\Throwable $e) {
            $context = $this->extractExceptionContext($e, $model, $endpoint);
            Log::error('Gemini testConnection exception', $context);
            return [
                'ok' => false,
                'message' => 'Bağlantı kurulamadı: ' . $context['message'],
            ];
        }
    }

    /**
     * Sends customer kitchen photo (+ optional surface mask) and catalog stone image to Gemini Image API.
     */
    public function generateCountertopDesign(
        string $kitchenStoragePath,
        Product $product,
        ?string $maskStoragePath = null
    ): array {
        $start = microtime(true);

        if (!$this->isConfigured()) {
            return [
                'success' => false,
                'error' => 'Yapay zekâ servisi henüz yapılandırılmamıştır.',
                'duration_ms' => 0,
            ];
        }

        $kitchenBinary = $this->readStorageFile($kitchenStoragePath);
        if (!$kitchenBinary) {
            return [
                'success' => false,
                'error' => 'Yüklenen mutfak fotoğrafı okunamadı.',
                'duration_ms' => 0,
            ];
        }

        $stoneBinary = $this->resolveProductImageBinary($product);
        if ($product->ai_reference_image && !$stoneBinary) {
            return [
                'success' => false,
                'error' => 'Bu taşın doku referansı okunamadı. Lütfen başka bir taş seçin.',
                'duration_ms' => 0,
            ];
        }

        $dimensions = getimagesizefromstring($kitchenBinary['data']);
        if (!$dimensions) {
            return ['success' => false, 'error' => 'Mutfak fotoğrafı geçerli değil.', 'duration_ms' => 0];
        }
        $aspectRatio = $this->nearestAspectRatio($dimensions[0], $dimensions[1]);
        $parts = [['text' => 'PHOTO A — TARGET CUSTOMER PHOTO. Only edit the following original kitchen photo. Preserve its exact room, composition, framing, geometry, camera angle, cabinets, windows, sink, objects and lighting.']];
        $prompt = "You are a photorealistic architectural interior visualizer for a master marble & granite workshop (Dörtyol Mermer).\n"
            . "TASK: Replace ONLY the countertop material in PHOTO A with the selected stone.\n"
            . "SELECTED STONE: {$product->name} ({$product->stone_type}, Color: {$product->color}, Surface Finish: {$product->surface}).\n"
            . "STRICT RULES:\n"
            . "1. Preserve the kitchen's exact architecture, cabinets, drawers, walls, backsplash (unless specifically marked as countertop), sink, faucet, appliances, objects, camera perspective, shadows, and ambient lighting.\n"
            . "2. Match the selected material across the countertop edges, depth and surface; when SAMPLE T is supplied, use it only as a material swatch.\n";

        // Image 1: Kitchen photo
        $parts[] = [
            'inlineData' => [
                'mimeType' => $kitchenBinary['mime'],
                'data' => base64_encode($kitchenBinary['data']),
            ],
        ];

        // Optional Mask Image
        if ($maskStoragePath) {
            $maskBinary = $this->readStorageFile($maskStoragePath);
            if ($maskBinary) {
                $parts[] = ['text' => 'MASK M — optional edit annotation for PHOTO A only. Modify the highlighted countertop surfaces; do not copy the mask or its brush strokes into the output.'];
                $prompt .= "3. If MASK M is present, edit only its marked countertop surface.\n";
                $parts[] = [
                    'inlineData' => [
                        'mimeType' => $maskBinary['mime'],
                        'data' => base64_encode($maskBinary['data']),
                    ],
                ];
            }
        }

        if ($stoneBinary) {
            $parts[] = ['text' => 'SAMPLE T — MATERIAL TEXTURE ONLY. The following is a stone swatch, not a target image. Transfer only colour, grains, veining and finish onto PHOTO A. Do not reproduce this sample or any layout, objects or lighting from it.'];
            $parts[] = ['inlineData' => ['mimeType' => $stoneBinary['mime'], 'data' => base64_encode($stoneBinary['data'])]];
        } else {
            $prompt .= "No sample texture image is provided; represent the named stone approximately using its colour, material and surface description.\n";
        }

        $prompt .= "Return ONE final edited PHOTO A as an image, with its original {$aspectRatio} framing. Never return SAMPLE T, a new kitchen, or a source other than PHOTO A. Preserve the room and replace only the countertop's stone appearance.";
        $parts[] = ['text' => $prompt];

        $model = $this->getActiveModel();
        $endpoint = rtrim((string) config('services.gemini.endpoint'), '/');

        try {
            $response = $this->httpClient(120)->post("{$endpoint}/models/{$model}:generateContent", [
                'contents' => [
                    ['role' => 'user', 'parts' => $parts],
                ],
                'generationConfig' => [
                    'responseModalities' => ['TEXT', 'IMAGE'],
                    'imageConfig' => ['aspectRatio' => $aspectRatio],
                ],
            ]);

            $durationMs = (int) round((microtime(true) - $start) * 1000);

            if (!$response->successful()) {
                $apiMsg = $response->json('error.message') ?? ('HTTP ' . $response->status());
                Log::error('Gemini generateCountertopDesign API error', [
                    'model' => $model,
                    'status' => $response->status(),
                    'api_error' => $this->sanitizeLogText((string) $apiMsg),
                    'duration_ms' => $durationMs,
                ]);
                return [
                    'success' => false,
                    'error' => "Görsel oluşturma sırasında servis hatası oluştu (HTTP {$response->status()}): {$apiMsg}",
                    'duration_ms' => $durationMs,
                ];
            }

            $candidates = $response->json('candidates', []);
            $invalidOutput = false;
            foreach ($candidates as $cand) {
                foreach ($cand['content']['parts'] ?? [] as $part) {
                    if (!empty($part['thought'])) {
                        continue;
                    }
                    $inline = $part['inlineData'] ?? $part['inline_data'] ?? null;
                    if ($inline && !empty($inline['data'])) {
                        $rawBytes = base64_decode($inline['data'], true);
                        $info = $rawBytes === false ? false : @getimagesizefromstring($rawBytes);
                        if (!$info || !in_array($info['mime'], ['image/jpeg', 'image/png', 'image/webp'], true)) {
                            continue;
                        }
                        if (!$this->matchesAspectRatio($info[0], $info[1], $aspectRatio) || ($stoneBinary && $this->looksLikeReference($rawBytes, $stoneBinary['data']))) {
                            $invalidOutput = true;
                            Log::warning('Gemini returned wrong target proportions or copied reference', ['model' => $model, 'aspect_ratio' => $aspectRatio, 'width' => $info[0], 'height' => $info[1]]);
                            continue;
                        }
                        $mime = $info['mime'];
                        $ext = str_contains($mime, 'jpeg') ? 'jpg' : (str_contains($mime, 'webp') ? 'webp' : 'png');
                        $outPath = 'ai-temp/outputs/' . date('Ymd') . '/' . Str::uuid() . '.' . $ext;
                        if (!Storage::disk('local')->put($outPath, $rawBytes)) {
                            return ['success' => false, 'api_completed' => true, 'error' => 'Oluşturulan görsel kaydedilemedi.', 'duration_ms' => $durationMs];
                        }

                        return [
                            'success' => true,
                            'api_completed' => true,
                            'path' => $outPath,
                            'has_texture_reference' => $stoneBinary !== null,
                            'duration_ms' => $durationMs,
                        ];
                    }
                }
            }

            Log::warning('Gemini generateCountertopDesign returned no image part', [
                'model' => $model,
                'duration_ms' => $durationMs,
            ]);

            return [
                'success' => false,
                'api_completed' => true,
                'error' => $invalidOutput ? 'Yapay zekâ, yüklediğiniz fotoğrafın kadrajına uygun bir sonuç vermedi. Hatalı sonuç gösterilmedi.' : 'Yapay zekâ modelinden geçerli bir görsel çıktısı alınamadı. Lütfen daha net bir mutfak fotoğrafı ile tekrar deneyin.',
                'duration_ms' => $durationMs,
            ];
        } catch (\Throwable $e) {
            $durationMs = (int) round((microtime(true) - $start) * 1000);
            $context = $this->extractExceptionContext($e, $model, $endpoint);
            $context['duration_ms'] = $durationMs;
            Log::error('Gemini generateCountertopDesign exception', $context);

            return [
                'success' => false,
                'error' => 'Yapay zekâ servisine bağlanılamadı. Lütfen biraz sonra tekrar deneyin.',
                'duration_ms' => $durationMs,
            ];
        }
    }

    private function httpClient(int $timeoutSeconds = 120)
    {
        $client = Http::withHeaders([
            'x-goog-api-key' => config('services.gemini.api_key'),
            'Content-Type' => 'application/json',
        ])->connectTimeout(15)->timeout($timeoutSeconds);

        $caBundle = storage_path('certs/cacert.pem');
        if (!ini_get('curl.cainfo') && !ini_get('openssl.cafile') && file_exists($caBundle)) {
            $client = $client->withOptions(['verify' => $caBundle]);
        }

        return $client;
    }

    private function extractExceptionContext(\Throwable $e, string $model, string $endpoint): array
    {
        $rawMessage = $e->getMessage();
        $curlErrno = null;
        if (preg_match('/cURL error (\d+):/i', $rawMessage, $m)) {
            $curlErrno = (int) $m[1];
        }

        $httpStatus = null;
        if ($e instanceof RequestException && $e->response) {
            $httpStatus = $e->response->status();
        }

        return [
            'exception' => get_class($e),
            'model' => $model,
            'endpoint' => $endpoint,
            'http_status' => $httpStatus,
            'curl_errno' => $curlErrno,
            'message' => $this->sanitizeLogText($rawMessage),
        ];
    }

    private function sanitizeLogText(string $text): string
    {
        $apiKey = trim((string) config('services.gemini.api_key'));
        if ($apiKey !== '') {
            $text = str_replace($apiKey, '[REDACTED_API_KEY]', $text);
        }
        return preg_replace('/(key=)[^&\s"\']+/i', '$1[REDACTED]', $text) ?? $text;
    }

    private function readStorageFile(string $relativePath): ?array
    {
        if (!Storage::disk('local')->exists($relativePath)) {
            return null;
        }
        $fullPath = Storage::disk('local')->path($relativePath);
        $data = @file_get_contents($fullPath);
        if ($data === false) {
            return null;
        }
        $mime = mime_content_type($fullPath) ?: 'image/jpeg';
        return ['data' => $data, 'mime' => $mime];
    }

    private function resolveProductImageBinary(Product $product): ?array
    {
        $path = $product->ai_reference_image;
        return $path && str_starts_with($path, 'ai-stone-references/') ? $this->readStorageFile($path) : null;
    }

    private function nearestAspectRatio(int $width, int $height): string
    {
        $choices = ['1:1' => 1, '2:3' => 2 / 3, '3:2' => 3 / 2, '3:4' => 3 / 4, '4:3' => 4 / 3, '4:5' => 4 / 5, '5:4' => 5 / 4, '9:16' => 9 / 16, '16:9' => 16 / 9, '21:9' => 21 / 9];
        $ratio = $width / $height;
        uasort($choices, fn ($a, $b) => abs(log($a / $ratio)) <=> abs(log($b / $ratio)));
        return array_key_first($choices);
    }

    private function matchesAspectRatio(int $width, int $height, string $ratio): bool
    {
        [$w, $h] = array_map('intval', explode(':', $ratio));
        return abs(log(($width / $height) / ($w / $h))) <= log(1.12);
    }

    // Reject a swatch returned as the edited customer photo, including re-encoded near-duplicates.
    private function looksLikeReference(string $output, string $reference): bool
    {
        if (hash('sha256', $output) === hash('sha256', $reference)) {
            return true;
        }
        $a = @imagecreatefromstring($output);
        $b = @imagecreatefromstring($reference);
        if (!$a || !$b) {
            return false;
        }
        if (abs(log((imagesx($a) / imagesy($a)) / (imagesx($b) / imagesy($b)))) > log(1.12)) {
            return false;
        }
        $size = 32;
        $thumbA = imagecreatetruecolor($size, $size);
        $thumbB = imagecreatetruecolor($size, $size);
        imagecopyresampled($thumbA, $a, 0, 0, 0, 0, $size, $size, imagesx($a), imagesy($a));
        imagecopyresampled($thumbB, $b, 0, 0, 0, 0, $size, $size, imagesx($b), imagesy($b));
        $difference = 0;
        for ($x = 0; $x < $size; $x++) {
            for ($y = 0; $y < $size; $y++) {
                $colorA = imagecolorat($thumbA, $x, $y);
                $colorB = imagecolorat($thumbB, $x, $y);
                foreach ([0, 8, 16] as $shift) {
                    $difference += abs((($colorA >> $shift) & 255) - (($colorB >> $shift) & 255));
                }
            }
        }
        return $difference / ($size * $size * 3) < 5;
    }
}
