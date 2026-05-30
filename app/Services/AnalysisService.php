<?php

namespace App\Services;

class AnalysisService
{
    public function analyze(string $content, string $dataType): array
    {
        $contentLower = strtolower($content);

        $riskScore = 20;
        $incidentType = 'Information générale';
        $complianceStatus = 'conforme';
        $recommendation = 'Aucune action urgente requise.';

        $criticalKeywords = [
            'failed login',
            'unauthorized',
            'brute force',
            'malware',
            'ransomware',
            'sql injection',
            'xss',
            'data leak',
            'breach',
            'root access',
            'admin access',
            'suspicious',
            'intrusion',
            'attaque',
            'mot de passe',
            'password',
        ];

        $mediumKeywords = [
            'warning',
            'error',
            'denied',
            'blocked',
            'expired',
            'sensitive',
            'confidential',
            'token',
            'api key',
            'email',
            'adresse ip',
            'ip',
        ];

        foreach ($criticalKeywords as $keyword) {
            if (str_contains($contentLower, $keyword)) {
                $riskScore += 20;
            }
        }

        foreach ($mediumKeywords as $keyword) {
            if (str_contains($contentLower, $keyword)) {
                $riskScore += 10;
            }
        }

        if (preg_match('/\b[\w\.-]+@[\w\.-]+\.\w{2,}\b/', $content)) {
            $riskScore += 10;
        }

        if (preg_match('/\b(?:\d{1,3}\.){3}\d{1,3}\b/', $content)) {
            $riskScore += 10;
        }

        if (preg_match('/password\s*[:=]\s*\S+/i', $content)) {
            $riskScore += 25;
        }

        if ($dataType === 'log') {
            $incidentType = 'Analyse de journal d’accès';
            $riskScore += 10;
        } elseif ($dataType === 'incident') {
            $incidentType = 'Incident de sécurité';
            $riskScore += 20;
        } elseif ($dataType === 'document') {
            $incidentType = 'Document à vérifier';
            $riskScore += 5;
        } else {
            $incidentType = 'Texte analysé';
        }

        if ($riskScore > 100) {
            $riskScore = 100;
        }

        if ($riskScore >= 80) {
            $severity = 'critique';
            $complianceStatus = 'non conforme';
            $recommendation = 'Déclencher une revue immédiate, vérifier les accès concernés et appliquer les mesures correctives.';
        } elseif ($riskScore >= 60) {
            $severity = 'élevée';
            $complianceStatus = 'à vérifier';
            $recommendation = 'Analyser l’origine de l’activité, contrôler les journaux et renforcer la surveillance.';
        } elseif ($riskScore >= 40) {
            $severity = 'moyenne';
            $complianceStatus = 'à vérifier';
            $recommendation = 'Vérifier le contenu analysé et confirmer qu’aucune donnée sensible n’est exposée.';
        } else {
            $severity = 'faible';
            $complianceStatus = 'conforme';
            $recommendation = 'Aucune action urgente requise. Continuer la surveillance normale.';
        }

        return [
            'incident_type' => $incidentType,
            'risk_score' => $riskScore,
            'severity' => $severity,
            'compliance_status' => $complianceStatus,
            'recommendation' => $recommendation,
        ];
    }
}