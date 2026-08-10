<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class OpenRouterService
{
    public function generateNarasi($laporan)
    {
        $prompt = "
        Anda adalah guru TK profesional.

        Berdasarkan catatan perkembangan berikut, buat narasi rapor.

        Ketentuan:
        - Maksimal 4 kalimat.
        - Bahasa Indonesia formal.
        - Nada positif.
        - Jangan menuliskan poin-poin.
        - Jangan mengulang aktivitas satu per satu.
        - Rangkum menjadi narasi perkembangan siswa.

        Data perkembangan:

        $laporan
        ";

                $response = Http::withHeaders([
                    'Authorization' => 'Bearer '.config('services.openrouter.api_key'),
                    'Content-Type' => 'application/json',
                    'HTTP-Referer' => config('app.url'),
                    'X-Title' => config('app.name'),
                ])->post(
                    'https://openrouter.ai/api/v1/chat/completions',
                    [
                        'model' => config('services.openrouter.model'),
                        'messages' => [
                            [
                                'role' => 'user',
                                'content' => $prompt
                            ]
                        ],
                        'temperature' => 0.5,
                        'max_tokens' => 700
                    ]
                );

                if(!$response->successful()){
                    throw new \Exception($response->body());
                }

        return $response['choices'][0]['message']['content'];
    }
}