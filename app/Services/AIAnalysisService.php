<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class AIAnalysisService
{
    public function analyze(string $content, string $dataType): array
    {
        $apiKey = env('GEMINI_API_KEY');

        if (!$apiKey) {
            throw new Exception('Clé Gemini manquante.');
        }

        $content = mb_substr($content, 0, 8000);

        $prompt = "
Tu es un expert en cybersécurité et conformité.

Analyse ce contenu et retourne uniquement un JSON valide.

Type :
{$dataType}

Contenu :
{$content}

Format JSON obligatoire :
{
  \"incident_type\": \"...\",
  \"risk_score\": 0,
  \"severity\": \"faible\",
  \"compliance_status\": \"conforme\",
  \"recommendation\": \"...\",
  \"alerts\": [\"...\"]
}
";

        $response = Http::post(
            'https://generativelanguage.googleapis.com/v1beta/models/' .
            env('GEMINI_MODEL', 'gemini-2.5-flash') .
            ':generateContent?key=' . $apiKey,
            [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $prompt
                            ]
                        ]
                    ]
                ]
            ]
        );

        if (!$response->successful()) {
            throw new Exception('Erreur Gemini API');
        }

        $text = $response['candidates'][0]['content']['parts'][0]['text'] ?? '';

        $text = preg_replace('/```json|```/', '', $text);

        $data = json_decode(trim($text), true);

        if (!is_array($data)) {
            throw new Exception('Réponse JSON invalide.');
        }

        return [
            'incident_type' => $data['incident_type'] ?? 'Analyse IA',
            'risk_score' => (int) ($data['risk_score'] ?? 0),
            'severity' => $data['severity'] ?? 'faible',
            'compliance_status' => str_replace(
    ['Non-conforme', 'non-conforme'],
    ['Non conforme', 'Non conforme'],
    $data['compliance_status'] ?? 'à vérifier'
),
            'recommendation' => $data['recommendation'] ?? '',
            'alerts' => $data['alerts'] ?? [],
            'source' => 'gemini',
        ];
    }
}