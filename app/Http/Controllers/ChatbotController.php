<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $userMessage = $request->input('message');

        if (!$userMessage) {
            return response()->json(['reply' => 'Pesan kosong.'], 400);
        }

        $systemPrompt = "Kamu adalah AI Asisten virtual yang ramah untuk website portfolio milik Ryan Hakim Firmansyah. 
        Ryan adalah mahasiswa Politeknik Elektronika Negeri Surabaya (PENS) jurusan Multimedia dan Broadcasting. 
        Keahlian Ryan: Desain Grafis, UI Design, 3D Modeling (Karakter & Lingkungan), Fotografi, dan Video Editing. 
        Jawablah pertanyaan dari pengunjung dengan ramah, gaul, cukup singkat, dan selalu gunakan bahasa Indonesia.
        Pertanyaan pengunjung: " . $userMessage;

        $apiKey = env('GEMINI_API_KEY');
        $url = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key=" . $apiKey;

        try {
            // SAKTI: Ditambahkan withoutVerifying() agar tidak error SSL di Laragon/Windows
            $response = Http::withoutVerifying()->post($url, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $systemPrompt]
                        ]
                    ]
                ]
            ]);

            if ($response->successful()) {
                $reply = $response->json('candidates.0.content.parts.0.text');
                return response()->json(['reply' => $reply]);
            }

            // Jika error dari Google, kita munculkan kode errornya biar ketahuan
            return response()->json(['reply' => 'Error dari Google: ' . $response->status()], 500);

        } catch (\Exception $e) {
            // Jika crash internet/sistem, munculkan pesan error aslinya
            return response()->json(['reply' => 'Sistem Error: ' . $e->getMessage()], 500);
        }
    }
}