<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;

class IpucuController extends Controller
{
    /** Tüm ipuçlarını JSON dosyasından okur. */
    private function ipuclari(): array
    {
        $yol = resource_path('data/ipuclari.json');

        return json_decode(file_get_contents($yol), true);
    }

    /** GET /api/ipuclari  (isteğe bağlı ?konu=AWS filtresi) */
    public function index(): JsonResponse
    {
        $liste = $this->ipuclari();
        $konu = request()->query('konu');

        if ($konu) {
            $liste = array_values(array_filter(
                $liste,
                fn ($i) => mb_strtolower($i['konu']) === mb_strtolower($konu)
            ));
        }

        return response()->json(['adet' => count($liste), 'veri' => $liste]);
    }

    /** GET /api/ipuclari/rastgele */
    public function rastgele(): JsonResponse
    {
        $liste = $this->ipuclari();

        return response()->json($liste[array_rand($liste)]);
    }

    /** GET /api/ipuclari/{id} */
    public function show(int $id): JsonResponse
    {
        foreach ($this->ipuclari() as $ipucu) {
            if ($ipucu['id'] === $id) {
                return response()->json($ipucu);
            }
        }

        return response()->json(['hata' => 'İpucu bulunamadı'], 404);
    }

    /** GET /api/durum */
    public function durum(): JsonResponse
    {
        return response()->json([
            'durum' => 'çalışıyor',
            'platform' => 'Google Cloud Compute Engine',
            'calisma_ortami' => 'Laravel '.app()->version().' / PHP '.PHP_VERSION,
            'zaman' => now()->toIso8601String(),
        ]);
    }
}
