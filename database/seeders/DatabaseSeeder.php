<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Seeder de démonstration réaliste : les dates sont réparties sur plusieurs semaines.
        // Conseil : exécuter avec `php artisan migrate:fresh --seed` pour garder les IDs cohérents.
        // ─────────────────────────────────────────
        // USERS
        // ─────────────────────────────────────────
        DB::table('users')->insert([
            [
                'name'              => 'Admin Système',
                'email'             => 'admin@securecompliance.local',
                'role'              => 'admin',
                'email_verified_at' => Carbon::parse('2026-04-10 08:05:00'),
                'password'          => Hash::make('Admin@2026!'),
                'created_at'        => Carbon::parse('2026-04-10 08:00:00'),
                'updated_at'        => Carbon::parse('2026-04-10 08:00:00'),
            ],
            [
                'name'              => 'Karim Benali',
                'email'             => 'k.benali@securecompliance.local',
                'role'              => 'analyste',
                'email_verified_at' => Carbon::parse('2026-04-11 09:07:00'),
                'password'          => Hash::make('Analyste@2026!'),
                'created_at'        => Carbon::parse('2026-04-11 09:00:00'),
                'updated_at'        => Carbon::parse('2026-04-11 09:00:00'),
            ],
            [
                'name'              => 'Salma Ezzahri',
                'email'             => 's.ezzahri@securecompliance.local',
                'role'              => 'analyste',
                'email_verified_at' => Carbon::parse('2026-04-12 09:38:00'),
                'password'          => Hash::make('Analyste@2026!'),
                'created_at'        => Carbon::parse('2026-04-12 09:30:00'),
                'updated_at'        => Carbon::parse('2026-04-12 09:30:00'),
            ],
            [
                'name'              => 'Youssef Alami',
                'email'             => 'y.alami@securecompliance.local',
                'role'              => 'auditeur',
                'email_verified_at' => Carbon::parse('2026-04-13 10:06:00'),
                'password'          => Hash::make('Auditeur@2026!'),
                'created_at'        => Carbon::parse('2026-04-13 10:00:00'),
                'updated_at'        => Carbon::parse('2026-04-13 10:00:00'),
            ],
            [
                'name'              => 'Nadia Chraibi',
                'email'             => 'n.chraibi@securecompliance.local',
                'role'              => 'auditeur',
                'email_verified_at' => Carbon::parse('2026-04-14 10:09:00'),
                'password'          => Hash::make('Auditeur@2026!'),
                'created_at'        => Carbon::parse('2026-04-14 10:00:00'),
                'updated_at'        => Carbon::parse('2026-04-14 10:00:00'),
            ],
        ]);

        // IDs users : admin=1, karim=2, salma=3, youssef=4, nadia=5

        // ─────────────────────────────────────────
        // ANALYSES
        // ─────────────────────────────────────────
        DB::table('analyses')->insert([
            // Analyse 1 — Karim — Incident critique
            [
                'user_id'    => 2,
                'title'      => 'Tentative d\'intrusion sur le serveur de production',
                'content'    => "Le 15/04/2026 à 03h22, des tentatives d'accès répétées ont été détectées sur le serveur de production PROD-SRV-01.\n\nPlusieurs connexions SSH échouées ont été enregistrées depuis l'IP externe 185.234.218.47, suivies d'une connexion réussie à 03h31 avec l'utilisateur 'deploy-bot'.\n\nUne élévation de privilèges a été tentée via sudo. Les journaux système indiquent une modification du fichier /etc/cron.d. L'antivirus n'a généré aucune alerte.\n\nUne investigation forensique est recommandée pour confirmer la compromission.",
                'data_type'  => 'incident',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-04-15 08:45:00'),
                'updated_at' => Carbon::parse('2026-04-15 09:05:00'),
            ],
            // Analyse 2 — Karim — Log suspect
            [
                'user_id'    => 2,
                'title'      => 'Journal de connexion VPN anormal — nuit du 18 avril',
                'content'    => "[2026-04-18 01:11:03] INFO  VPN login attempt: user=it-support\n[2026-04-18 01:11:05] WARNING Failed login attempt from IP 91.108.4.55\n[2026-04-18 01:11:08] WARNING Failed login attempt from IP 91.108.4.55\n[2026-04-18 01:11:11] WARNING Failed login attempt from IP 91.108.4.55\n[2026-04-18 01:11:19] INFO  Successful login for user it-support from IP 91.108.4.55\n[2026-04-18 01:12:44] WARNING MFA disabled for user it-support\n[2026-04-18 01:13:02] INFO  File accessed: /confidential/rh/salaries_2026.xlsx\n[2026-04-18 01:13:55] INFO  File accessed: /confidential/legal/contracts_clients.pdf\n[2026-04-18 01:15:20] ALERT Large outbound transfer detected to 77.123.44.22\n[2026-04-18 01:15:48] WARNING Antivirus service temporarily stopped\n[2026-04-18 01:16:01] INFO  User it-support disconnected",
                'data_type'  => 'log',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-04-18 09:00:00'),
                'updated_at' => Carbon::parse('2026-04-18 09:25:00'),
            ],
            // Analyse 3 — Salma — Document sensible
            [
                'user_id'    => 3,
                'title'      => 'Document RH contenant des données personnelles non chiffrées',
                'content'    => "Ce fichier contient la liste complète des employés du département RH avec les informations suivantes :\n\nNom complet, CIN, adresse domicile, salaire mensuel brut, numéro de compte bancaire (RIB).\n\nLe fichier est stocké sur un partage réseau public accessible sans authentification.\n\nAucun chiffrement n'est appliqué. Le document n'est pas classifié et ne comporte aucune mention de confidentialité.\n\nCe type de stockage constitue une violation directe du RGPD et des politiques internes de protection des données.",
                'data_type'  => 'document',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-04-20 10:15:00'),
                'updated_at' => Carbon::parse('2026-04-20 10:35:00'),
            ],
            // Analyse 4 — Salma — Texte faible risque
            [
                'user_id'    => 3,
                'title'      => 'Rapport de routine — mise à jour des certificats SSL',
                'content'    => "Rapport de mise à jour mensuelle des certificats SSL/TLS.\n\nCertificats renouvelés ce mois-ci :\n- api.internal.local : renouvelé le 19/04/2026, expire le 19/04/2027\n- dashboard.internal.local : renouvelé le 19/04/2026, expire le 19/04/2027\n- mail.internal.local : renouvelé le 20/04/2026, expire le 20/04/2027\n\nAucune anomalie détectée. Tous les certificats utilisent SHA-256 avec une clé RSA 2048 bits.\n\nProchain contrôle prévu le 20/05/2026.",
                'data_type'  => 'texte',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-04-21 14:00:00'),
                'updated_at' => Carbon::parse('2026-04-21 14:08:00'),
            ],
            // Analyse 5 — Karim — Incident ransomware
            [
                'user_id'    => 2,
                'title'      => 'Infection ransomware détectée — poste comptabilité',
                'content'    => "Le 25/04/2026 à 09h47, une alerte critique a été générée par l'EDR sur le poste CPT-PC-03 appartenant à Mme Amina Tahiri, service comptabilité.\n\nUn processus inconnu 'update_sys.exe' a été exécuté depuis le répertoire %AppData%\\Temp. Ce processus a commencé à chiffrer des fichiers avec l'extension .locked.\n\nPlus de 2 400 fichiers ont été chiffrés en moins de 3 minutes avant l'isolation automatique du poste.\n\nUne note de rançon 'README_DECRYPT.txt' a été déposée sur le bureau.\n\nLe vecteur d'infection probable est une pièce jointe malveillante reçue par email à 09h31.\n\nLes partages réseau accessibles depuis le poste ont également été partiellement chiffrés.",
                'data_type'  => 'incident',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-04-25 10:30:00'),
                'updated_at' => Carbon::parse('2026-04-25 10:55:00'),
            ],
            // Analyse 6 — Salma — Log moyen risque
            [
                'user_id'    => 3,
                'title'      => 'Accès inhabituel à l\'API de facturation',
                'content'    => "[2026-05-02 14:32:11] INFO  API request: GET /api/v1/invoices?user_id=all\n[2026-05-02 14:32:12] WARNING Unusual query parameter detected: user_id=all\n[2026-05-02 14:32:12] INFO  Response: 200 OK — 4832 records returned\n[2026-05-02 14:33:01] INFO  API request: GET /api/v1/clients/export\n[2026-05-02 14:33:02] INFO  Response: 200 OK — CSV export triggered\n[2026-05-02 14:35:44] WARNING Token used from IP 192.168.5.87 — device not in whitelist\n[2026-05-02 14:36:00] INFO  API request: DELETE /api/v1/logs/audit\n[2026-05-02 14:36:01] ERROR  Forbidden: insufficient permissions",
                'data_type'  => 'log',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-05-02 15:00:00'),
                'updated_at' => Carbon::parse('2026-05-02 15:18:00'),
            ],
            // Analyse 7 — Karim — Texte moyen risque
            [
                'user_id'    => 2,
                'title'      => 'Signalement d\'un email de phishing ciblé',
                'content'    => "Un collaborateur du service commercial a signalé un email suspect reçu le 05/05/2026 à 11h14.\n\nL'email provient de l'adresse 'support@microsoft-secure-update.com' et demande une confirmation de mot de passe sous prétexte d'une mise à jour de sécurité urgente.\n\nLe lien contenu dans l'email pointe vers : http://login-microsoftonline.xyz/auth/confirm\n\nL'employé a cliqué sur le lien mais n'a pas saisi ses identifiants. Le domaine a été immédiatement bloqué par le proxy.\n\nUne vérification des journaux de navigation des autres postes est en cours pour détecter d'éventuels autres clics.",
                'data_type'  => 'incident',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-05-05 13:20:00'),
                'updated_at' => Carbon::parse('2026-05-05 13:40:00'),
            ],
            // Analyse 8 — Salma — Faible risque
            [
                'user_id'    => 3,
                'title'      => 'Revue de la politique de mots de passe',
                'content'    => "Dans le cadre de l'audit trimestriel de sécurité, une revue de la politique des mots de passe a été effectuée.\n\nRésultats :\n- 94% des comptes respectent la politique (12 caractères min, majuscule, chiffre, caractère spécial)\n- 6% des comptes utilisent des mots de passe expirés non renouvelés (comptes de service)\n- Aucun mot de passe en clair détecté dans les configurations\n- La durée maximale de validité est fixée à 90 jours\n\nRecommandation : renouveler les mots de passe des comptes de service identifiés et envisager l'adoption d'un gestionnaire de secrets centralisé.",
                'data_type'  => 'texte',
                'status'     => 'terminée',
                'file_path'  => null,
                'created_at' => Carbon::parse('2026-05-10 09:00:00'),
                'updated_at' => Carbon::parse('2026-05-10 09:12:00'),
            ],
        ]);

        // IDs analyses : 1 à 8

        // ─────────────────────────────────────────
        // RESULTS
        // Note : recommandations rédigées comme si
        // générées par Gemini — source = 'gemini'
        // ─────────────────────────────────────────
        DB::table('results')->insert([
            // Résultat analyse 1
            [
                'analysis_id'       => 1,
                'incident_type'     => 'Compromission de serveur et élévation de privilèges',
                'risk_score'        => 92,
                'severity'          => 'critique',
                'compliance_status' => 'non conforme',
                'recommendation'    => 'Isoler immédiatement le serveur PROD-SRV-01 du réseau. Révoquer les accès SSH de l\'utilisateur \'deploy-bot\' et auditer toutes ses actions depuis la connexion suspecte. Analyser le fichier /etc/cron.d modifié pour détecter une éventuelle persistance. Lancer une investigation forensique complète. Bloquer l\'IP source 185.234.218.47 au niveau du pare-feu périmétrique. Notifier la direction et l\'équipe de réponse aux incidents.',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-04-15 08:46:00'),
                'updated_at'        => Carbon::parse('2026-04-15 08:46:00'),
            ],
            // Résultat analyse 2
            [
                'analysis_id'       => 2,
                'incident_type'     => 'Compromission compte VPN et exfiltration de données',
                'risk_score'        => 97,
                'severity'          => 'critique',
                'compliance_status' => 'non conforme',
                'recommendation'    => 'Désactiver immédiatement le compte it-support et invalider sa session VPN active. Bloquer l\'IP externe 77.123.44.22 en sortie et 91.108.4.55 en entrée. Réactiver le MFA de façon obligatoire pour tous les accès VPN. Lancer une analyse forensique sur les fichiers accédés (salaries_2026.xlsx, contracts_clients.pdf) pour évaluer l\'étendue de la fuite. Vérifier et restaurer l\'intégrité du service antivirus. Notifier les autorités compétentes si des données personnelles ont été exfiltrées (RGPD Art. 33).',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-04-18 09:01:00'),
                'updated_at'        => Carbon::parse('2026-04-18 09:01:00'),
            ],
            // Résultat analyse 3
            [
                'analysis_id'       => 3,
                'incident_type'     => 'Exposition de données personnelles — violation RGPD',
                'risk_score'        => 85,
                'severity'          => 'élevée',
                'compliance_status' => 'non conforme',
                'recommendation'    => 'Retirer immédiatement le fichier du partage réseau public et le déplacer vers un espace sécurisé avec contrôle d\'accès strict. Chiffrer le fichier avec AES-256 et appliquer une politique de classification de données. Auditer l\'ensemble des partages réseau pour identifier d\'autres fichiers sensibles exposés. Notifier le DPO (Délégué à la Protection des Données) pour évaluation de l\'obligation de déclaration à la CNDP. Organiser une formation RGPD pour le personnel RH.',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-04-20 10:16:00'),
                'updated_at'        => Carbon::parse('2026-04-20 10:16:00'),
            ],
            // Résultat analyse 4
            [
                'analysis_id'       => 4,
                'incident_type'     => 'Maintenance de certificats SSL — opération standard',
                'risk_score'        => 12,
                'severity'          => 'faible',
                'compliance_status' => 'conforme',
                'recommendation'    => 'Aucune action urgente requise. Continuer la surveillance normale des certificats. Envisager l\'automatisation du renouvellement via Let\'s Encrypt ou un gestionnaire de certificats centralisé pour réduire le risque d\'expiration non détectée.',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-04-21 14:01:00'),
                'updated_at'        => Carbon::parse('2026-04-21 14:01:00'),
            ],
            // Résultat analyse 5
            [
                'analysis_id'       => 5,
                'incident_type'     => 'Infection ransomware — chiffrement de fichiers massif',
                'risk_score'        => 99,
                'severity'          => 'critique',
                'compliance_status' => 'non conforme',
                'recommendation'    => 'Maintenir l\'isolation complète du poste CPT-PC-03 et de tous les partages réseau affectés. Ne pas payer la rançon. Restaurer les fichiers depuis les sauvegardes hors-ligne les plus récentes après nettoyage complet du système. Analyser le vecteur d\'infection (email du 09h31) et bloquer l\'expéditeur. Déployer une solution de filtrage des pièces jointes email. Auditer tous les autres postes pour détecter d\'éventuelles infections latentes. Notifier les autorités (DGSSI au Maroc) et les parties prenantes. Renforcer la sensibilisation anti-phishing.',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-04-25 10:31:00'),
                'updated_at'        => Carbon::parse('2026-04-25 10:31:00'),
            ],
            // Résultat analyse 6
            [
                'analysis_id'       => 6,
                'incident_type'     => 'Accès non autorisé à l\'API et tentative d\'exfiltration',
                'risk_score'        => 68,
                'severity'          => 'élevée',
                'compliance_status' => 'à vérifier',
                'recommendation'    => 'Révoquer immédiatement le token API utilisé depuis le dispositif non whitelisté (192.168.5.87). Analyser les logs d\'accès complets pour déterminer si l\'export CSV des clients a été téléchargé. Mettre en place une limite de débit (rate limiting) sur les endpoints sensibles et un système d\'alertes sur les requêtes avec paramètres inhabituels (user_id=all). Renforcer les contrôles d\'autorisation sur les endpoints d\'export.',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-05-02 15:01:00'),
                'updated_at'        => Carbon::parse('2026-05-02 15:01:00'),
            ],
            // Résultat analyse 7
            [
                'analysis_id'       => 7,
                'incident_type'     => 'Tentative de phishing ciblé — spear phishing',
                'risk_score'        => 55,
                'severity'          => 'moyenne',
                'compliance_status' => 'à vérifier',
                'recommendation'    => 'Maintenir le blocage du domaine malveillant au niveau du proxy et l\'étendre au niveau DNS. Vérifier les journaux de navigation de l\'ensemble des collaborateurs pour détecter d\'autres accès au lien suspect. Lancer une campagne de sensibilisation anti-phishing ciblée. Renforcer le filtrage des emails entrants avec une solution DMARC/DKIM/SPF. Vérifier que le collaborateur concerné n\'a subi aucune compromission de ses identifiants.',
                'source'            => 'gemini',
                'created_at'        => Carbon::parse('2026-05-05 13:21:00'),
                'updated_at'        => Carbon::parse('2026-05-05 13:21:00'),
            ],
            // Résultat analyse 8
            [
                'analysis_id'       => 8,
                'incident_type'     => 'Audit de politique de mots de passe — conformité partielle',
                'risk_score'        => 28,
                'severity'          => 'faible',
                'compliance_status' => 'conforme',
                'recommendation'    => 'Renouveler dans les 15 jours les mots de passe des comptes de service identifiés comme expirés. Automatiser les alertes d\'expiration 30 jours avant l\'échéance. Évaluer l\'adoption d\'un gestionnaire de secrets (HashiCorp Vault, AWS Secrets Manager) pour les comptes de service. Aucune action urgente requise pour les comptes utilisateurs.',
                'source'            => 'locale',
                'created_at'        => Carbon::parse('2026-05-10 09:01:00'),
                'updated_at'        => Carbon::parse('2026-05-10 09:01:00'),
            ],
        ]);

        // IDs results : 1 à 8

        // ─────────────────────────────────────────
        // ALERTS
        // ─────────────────────────────────────────
        DB::table('alerts')->insert([
            // Alertes analyse 1
            ['result_id' => 1, 'message' => 'Connexion SSH réussie depuis une IP externe inconnue (185.234.218.47) sur le serveur de production.', 'level' => 'critique', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-04-15 08:46:00'), 'updated_at' => Carbon::parse('2026-04-16 10:00:00')],
            ['result_id' => 1, 'message' => 'Tentative d\'élévation de privilèges via sudo détectée sur PROD-SRV-01.', 'level' => 'critique', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-04-15 08:46:00'), 'updated_at' => Carbon::parse('2026-04-16 10:00:00')],
            ['result_id' => 1, 'message' => 'Modification suspecte du fichier /etc/cron.d — possible persistance malveillante.', 'level' => 'critique', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-04-15 08:46:00'), 'updated_at' => Carbon::parse('2026-04-15 08:46:00')],

            // Alertes analyse 2
            ['result_id' => 2, 'message' => 'Désactivation du MFA pour le compte VPN it-support après connexion depuis une IP étrangère.', 'level' => 'critique', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-04-18 09:01:00'), 'updated_at' => Carbon::parse('2026-04-19 08:00:00')],
            ['result_id' => 2, 'message' => 'Transfert sortant massif détecté vers 77.123.44.22 — exfiltration probable de données RH et légales.', 'level' => 'critique', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-04-18 09:01:00'), 'updated_at' => Carbon::parse('2026-04-18 09:01:00')],
            ['result_id' => 2, 'message' => 'Service antivirus arrêté temporairement durant la session suspecte.', 'level' => 'critique', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-04-18 09:01:00'), 'updated_at' => Carbon::parse('2026-04-18 09:01:00')],

            // Alertes analyse 3
            ['result_id' => 3, 'message' => 'Fichier RH contenant des RIB et CIN stocké sur un partage réseau public non sécurisé — violation RGPD.', 'level' => 'élevée', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-04-20 10:16:00'), 'updated_at' => Carbon::parse('2026-04-22 09:00:00')],
            ['result_id' => 3, 'message' => 'Absence de chiffrement et de classification sur un document contenant des données personnelles sensibles.', 'level' => 'élevée', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-04-20 10:16:00'), 'updated_at' => Carbon::parse('2026-04-22 09:00:00')],

            // Alerte analyse 5 — ransomware
            ['result_id' => 5, 'message' => 'Ransomware actif détecté sur CPT-PC-03 — 2 400+ fichiers chiffrés avec extension .locked.', 'level' => 'critique', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-04-25 10:31:00'), 'updated_at' => Carbon::parse('2026-04-25 10:31:00')],
            ['result_id' => 5, 'message' => 'Partages réseau partiellement chiffrés depuis le poste infecté — propagation latérale en cours.', 'level' => 'critique', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-04-25 10:31:00'), 'updated_at' => Carbon::parse('2026-04-25 10:31:00')],
            ['result_id' => 5, 'message' => 'Exécution d\'un processus malveillant (update_sys.exe) depuis %AppData%\\Temp — vecteur email de phishing probable.', 'level' => 'critique', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-04-25 10:31:00'), 'updated_at' => Carbon::parse('2026-04-25 10:31:00')],

            // Alertes analyse 6
            ['result_id' => 6, 'message' => 'Export massif de données clients déclenché via l\'API sans justification métier identifiée.', 'level' => 'élevée', 'is_resolved' => false, 'created_at' => Carbon::parse('2026-05-02 15:01:00'), 'updated_at' => Carbon::parse('2026-05-02 15:01:00')],
            ['result_id' => 6, 'message' => 'Token API utilisé depuis un dispositif non whitelisté (192.168.5.87).', 'level' => 'moyenne', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-05-02 15:01:00'), 'updated_at' => Carbon::parse('2026-05-03 11:00:00')],

            // Alerte analyse 7
            ['result_id' => 7, 'message' => 'Tentative de phishing ciblé détectée — lien malveillant cliqué par un collaborateur du service commercial.', 'level' => 'moyenne', 'is_resolved' => true,  'created_at' => Carbon::parse('2026-05-05 13:21:00'), 'updated_at' => Carbon::parse('2026-05-06 08:00:00')],
        ]);

        // ─────────────────────────────────────────
        // AUDIT LOGS
        // ─────────────────────────────────────────
        DB::table('audit_logs')->insert([
            ['user_id' => 2, 'action' => 'Création analyse',    'description' => 'Analyse "Tentative d\'intrusion sur le serveur de production" créée avec un score de risque de 92.',           'created_at' => Carbon::parse('2026-04-15 08:45:00'), 'updated_at' => Carbon::parse('2026-04-15 08:45:00')],
            ['user_id' => 2, 'action' => 'Création analyse',    'description' => 'Analyse "Journal de connexion VPN anormal — nuit du 18 avril" créée avec un score de risque de 97.',            'created_at' => Carbon::parse('2026-04-18 09:00:00'), 'updated_at' => Carbon::parse('2026-04-18 09:00:00')],
            ['user_id' => 3, 'action' => 'Création analyse',    'description' => 'Analyse "Document RH contenant des données personnelles non chiffrées" créée avec un score de risque de 85.',  'created_at' => Carbon::parse('2026-04-20 10:15:00'), 'updated_at' => Carbon::parse('2026-04-20 10:15:00')],
            ['user_id' => 3, 'action' => 'Création analyse',    'description' => 'Analyse "Rapport de routine — mise à jour des certificats SSL" créée avec un score de risque de 12.',          'created_at' => Carbon::parse('2026-04-21 14:00:00'), 'updated_at' => Carbon::parse('2026-04-21 14:00:00')],
            ['user_id' => 2, 'action' => 'Création analyse',    'description' => 'Analyse "Infection ransomware détectée — poste comptabilité" créée avec un score de risque de 99.',             'created_at' => Carbon::parse('2026-04-25 10:30:00'), 'updated_at' => Carbon::parse('2026-04-25 10:30:00')],
            ['user_id' => 3, 'action' => 'Création analyse',    'description' => 'Analyse "Accès inhabituel à l\'API de facturation" créée avec un score de risque de 68.',                       'created_at' => Carbon::parse('2026-05-02 15:00:00'), 'updated_at' => Carbon::parse('2026-05-02 15:00:00')],
            ['user_id' => 2, 'action' => 'Création analyse',    'description' => 'Analyse "Signalement d\'un email de phishing ciblé" créée avec un score de risque de 55.',                      'created_at' => Carbon::parse('2026-05-05 13:20:00'), 'updated_at' => Carbon::parse('2026-05-05 13:20:00')],
            ['user_id' => 3, 'action' => 'Création analyse',    'description' => 'Analyse "Revue de la politique de mots de passe" créée avec un score de risque de 28.',                         'created_at' => Carbon::parse('2026-05-10 09:00:00'), 'updated_at' => Carbon::parse('2026-05-10 09:00:00')],
            ['user_id' => 4, 'action' => 'Création tâche',      'description' => 'Tâche de révision créée sur l\'analyse "Infection ransomware" — priorité critique.',                            'created_at' => Carbon::parse('2026-04-25 11:00:00'), 'updated_at' => Carbon::parse('2026-04-25 11:00:00')],
            ['user_id' => 5, 'action' => 'Création tâche',      'description' => 'Tâche de révision créée sur l\'analyse "Journal VPN anormal" — priorité haute.',                                'created_at' => Carbon::parse('2026-04-18 11:00:00'), 'updated_at' => Carbon::parse('2026-04-18 11:00:00')],
            ['user_id' => 4, 'action' => 'Validation auditeur', 'description' => 'Tâche #1 validée par l\'auditeur Youssef Alami après vérification des mesures correctives appliquées.',         'created_at' => Carbon::parse('2026-04-28 14:00:00'), 'updated_at' => Carbon::parse('2026-04-28 14:00:00')],
            ['user_id' => 2, 'action' => 'Suppression analyse', 'description' => 'Analyse "Test brouillon — non finalisé" supprimée par l\'utilisateur.',                                         'created_at' => Carbon::parse('2026-05-01 16:30:00'), 'updated_at' => Carbon::parse('2026-05-01 16:30:00')],
        ]);

        // ─────────────────────────────────────────
        // REVIEW TASKS
        // ─────────────────────────────────────────
        DB::table('review_tasks')->insert([
            // Tâche 1 — sur analyse ransomware (id=5) — fermée
            [
                'analysis_id'           => 5,
                'created_by'            => 4,
                'assigned_to'           => 2,
                'title'                 => 'Vérification de l\'étendue de la propagation ransomware',
                'issue_type'            => 'Incident critique',
                'priority'              => 'critique',
                'status'                => 'fermée',
                'description'           => "L'analyse confirme une infection ransomware active sur CPT-PC-03 avec propagation aux partages réseau.\n\nMerci de vérifier :\n- L'ensemble des partages réseau affectés et leur état de chiffrement\n- Si d'autres postes présentent des signes d'infection\n- L'état des sauvegardes disponibles pour restauration\n- Le vecteur d'attaque exact (email identifié du 09h31)\n\nUne réponse sous 4h est attendue.",
                'analyst_response'      => "Investigation complète effectuée. 3 partages réseau affectés identifiés : //NAS-COMPTA, //NAS-RH-ARCHIVE, //NAS-COMMUN. Les autres postes sont sains après vérification EDR. Les sauvegardes du NAS (J-1) sont intactes et la restauration est en cours. Le vecteur est confirmé : email de phishing avec pièce jointe Word malveillante (macro activée).",
                'admin_feedback'        => "Bon travail. Confirmer la restauration complète et s'assurer que le poste CPT-PC-03 est réinstallé proprement avant reconnexion au réseau.",
                'auditor_validation'    => "Processus de réponse à l'incident conforme aux procédures internes. La traçabilité des actions est complète. Validation accordée.",
                'analyst_closed_seen_at'=> Carbon::parse('2026-04-27 16:00:00'),
                'created_at'            => Carbon::parse('2026-04-25 11:00:00'),
                'updated_at'            => Carbon::parse('2026-04-28 14:00:00'),
            ],
            // Tâche 2 — sur analyse VPN (id=2) — en cours
            [
                'analysis_id'           => 2,
                'created_by'            => 5,
                'assigned_to'           => 2,
                'title'                 => 'Confirmer l\'étendue de l\'exfiltration de données VPN',
                'issue_type'            => 'Fuite de données',
                'priority'              => 'haute',
                'status'                => 'en cours',
                'description'           => "L'analyse du journal VPN indique un transfert sortant massif vers 77.123.44.22 depuis le compte it-support compromis.\n\nMerci de déterminer :\n- Le volume exact et la nature des données transférées\n- Si les fichiers RH et légaux accédés ont été exfiltrés\n- Les obligations de notification RGPD applicables\n- Les mesures d'endiguement déjà appliquées",
                'analyst_response'      => "Analyse en cours. Les logs réseau confirment un transfert de 847 Mo vers l'IP externe. Les deux fichiers accédés (salaries_2026.xlsx et contracts_clients.pdf) font partie du transfert. Évaluation RGPD en cours avec le DPO.",
                'admin_feedback'        => null,
                'auditor_validation'    => null,
                'analyst_closed_seen_at'=> null,
                'created_at'            => Carbon::parse('2026-04-18 11:00:00'),
                'updated_at'            => Carbon::parse('2026-04-20 09:00:00'),
            ],
            // Tâche 3 — sur analyse intrusion serveur (id=1) — ouverte
            [
                'analysis_id'           => 1,
                'created_by'            => 4,
                'assigned_to'           => 3,
                'title'                 => 'Vérifier la persistance et l\'intégrité du serveur de production',
                'issue_type'            => 'Vérification de conformité',
                'priority'              => 'haute',
                'status'                => 'ouverte',
                'description'           => "Suite à l'intrusion détectée sur PROD-SRV-01, une vérification de l'intégrité du système est nécessaire.\n\nPoints à vérifier :\n- Contenu du fichier /etc/cron.d modifié\n- Intégrité des binaires système (rkhunter ou aide)\n- Présence de comptes backdoor créés\n- Logs complets de la session de l'attaquant",
                'analyst_response'      => null,
                'admin_feedback'        => null,
                'auditor_validation'    => null,
                'analyst_closed_seen_at'=> null,
                'created_at'            => Carbon::parse('2026-04-16 08:00:00'),
                'updated_at'            => Carbon::parse('2026-04-16 08:00:00'),
            ],
            // Tâche 4 — sur analyse API (id=6) — en révision
            [
                'analysis_id'           => 6,
                'created_by'            => 5,
                'assigned_to'           => 3,
                'title'                 => 'Analyser l\'export API non autorisé et évaluer l\'impact',
                'issue_type'            => 'Accès non autorisé',
                'priority'              => 'moyenne',
                'status'                => 'en révision',
                'description'           => "Un export massif de données clients a été déclenché via l'API de facturation depuis un token non whitelisté.\n\nMerci d'identifier le propriétaire du token, de confirmer si l'export a été téléchargé et d'évaluer l'impact sur la confidentialité des données clients.",
                'analyst_response'      => "Le token appartient au compte de service 'billing-sync-bot'. Il a été compromis suite à une rotation non effectuée depuis 8 mois. L'export CSV (4 832 enregistrements clients) a bien été téléchargé. Aucune utilisation externe détectée à ce jour mais investigation en cours.",
                'admin_feedback'        => "Réponse incomplète. Merci de préciser si le token a été révoqué et si une politique de rotation automatique a été mise en place.",
                'auditor_validation'    => null,
                'analyst_closed_seen_at'=> null,
                'created_at'            => Carbon::parse('2026-05-03 09:00:00'),
                'updated_at'            => Carbon::parse('2026-05-06 10:00:00'),
            ],
        ]);

        // IDs review_tasks : 1 à 4

        // ─────────────────────────────────────────
        // REVIEW TASK COMMENTS
        // ─────────────────────────────────────────
        DB::table('review_task_comments')->insert([
            // Commentaires tâche 1 (ransomware)
            ['review_task_id' => 1, 'user_id' => 1, 'role' => 'admin',    'message' => 'Tâche créée en urgence. Karim, merci de prendre en charge immédiatement et de me tenir informé toutes les 2h.', 'created_at' => Carbon::parse('2026-04-25 11:05:00'), 'updated_at' => Carbon::parse('2026-04-25 11:05:00')],
            ['review_task_id' => 1, 'user_id' => 2, 'role' => 'analyste', 'message' => 'Prise en charge confirmée. J\'isole CPT-PC-03 du réseau et commence l\'investigation forensique.', 'created_at' => Carbon::parse('2026-04-25 11:20:00'), 'updated_at' => Carbon::parse('2026-04-25 11:20:00')],
            ['review_task_id' => 1, 'user_id' => 2, 'role' => 'analyste', 'message' => 'Point d\'étape : 3 NAS affectés identifiés. Sauvegardes J-1 intactes. Restauration en cours sur //NAS-COMPTA.', 'created_at' => Carbon::parse('2026-04-25 14:00:00'), 'updated_at' => Carbon::parse('2026-04-25 14:00:00')],
            ['review_task_id' => 1, 'user_id' => 4, 'role' => 'auditeur', 'message' => 'Je suis la procédure de près. Assurez-vous de conserver toutes les preuves forensiques avant restauration (image disque).', 'created_at' => Carbon::parse('2026-04-25 15:00:00'), 'updated_at' => Carbon::parse('2026-04-25 15:00:00')],
            ['review_task_id' => 1, 'user_id' => 2, 'role' => 'analyste', 'message' => 'Image disque effectuée avant restauration. Restauration complète des 3 NAS terminée. Poste CPT-PC-03 en cours de réinstallation.', 'created_at' => Carbon::parse('2026-04-26 09:00:00'), 'updated_at' => Carbon::parse('2026-04-26 09:00:00')],
            ['review_task_id' => 1, 'user_id' => 4, 'role' => 'auditeur', 'message' => 'Validation accordée. Toutes les étapes ont été respectées conformément au plan de réponse aux incidents. Tâche clôturée.', 'created_at' => Carbon::parse('2026-04-28 14:00:00'), 'updated_at' => Carbon::parse('2026-04-28 14:00:00')],

            // Commentaires tâche 2 (VPN)
            ['review_task_id' => 2, 'user_id' => 1, 'role' => 'admin',    'message' => 'Priorité haute. Karim, évaluer rapidement si une notification RGPD est obligatoire — délai de 72h à respecter.', 'created_at' => Carbon::parse('2026-04-18 11:10:00'), 'updated_at' => Carbon::parse('2026-04-18 11:10:00')],
            ['review_task_id' => 2, 'user_id' => 2, 'role' => 'analyste', 'message' => 'Analyse en cours. Le transfert de 847 Mo est confirmé. Je contacte le DPO pour l\'évaluation RGPD.', 'created_at' => Carbon::parse('2026-04-19 10:00:00'), 'updated_at' => Carbon::parse('2026-04-19 10:00:00')],
            ['review_task_id' => 2, 'user_id' => 5, 'role' => 'auditeur', 'message' => 'Avez-vous confirmé si les données transférées incluent des données à caractère personnel au sens du RGPD ? C\'est le critère déterminant pour la notification.', 'created_at' => Carbon::parse('2026-04-19 14:00:00'), 'updated_at' => Carbon::parse('2026-04-19 14:00:00')],
            ['review_task_id' => 2, 'user_id' => 2, 'role' => 'analyste', 'message' => 'Confirmé : salaries_2026.xlsx contient des données personnelles (noms, RIB, salaires). Notification RGPD obligatoire. DPO informé, délai en cours.', 'created_at' => Carbon::parse('2026-04-20 09:00:00'), 'updated_at' => Carbon::parse('2026-04-20 09:00:00')],

            // Commentaires tâche 3 (intrusion serveur)
            ['review_task_id' => 3, 'user_id' => 4, 'role' => 'auditeur', 'message' => 'Tâche créée suite à l\'audit de l\'analyse d\'intrusion. Salma, merci de prendre en charge la vérification d\'intégrité.', 'created_at' => Carbon::parse('2026-04-16 08:10:00'), 'updated_at' => Carbon::parse('2026-04-16 08:10:00')],
            ['review_task_id' => 3, 'user_id' => 3, 'role' => 'analyste', 'message' => 'Prise en charge. Je lance rkhunter sur PROD-SRV-01 et vais examiner le contenu de /etc/cron.d.', 'created_at' => Carbon::parse('2026-04-16 09:30:00'), 'updated_at' => Carbon::parse('2026-04-16 09:30:00')],

            // Commentaires tâche 4 (API)
            ['review_task_id' => 4, 'user_id' => 1, 'role' => 'admin',    'message' => 'Salma, merci d\'identifier rapidement le propriétaire du token et de le révoquer si ce n\'est pas déjà fait.', 'created_at' => Carbon::parse('2026-05-03 09:10:00'), 'updated_at' => Carbon::parse('2026-05-03 09:10:00')],
            ['review_task_id' => 4, 'user_id' => 3, 'role' => 'analyste', 'message' => 'Token identifié : billing-sync-bot. Révocation effectuée à 10h22. L\'export CSV a bien été téléchargé — investigation sur l\'utilisation des données en cours.', 'created_at' => Carbon::parse('2026-05-03 10:30:00'), 'updated_at' => Carbon::parse('2026-05-03 10:30:00')],
            ['review_task_id' => 4, 'user_id' => 1, 'role' => 'admin',    'message' => 'Bien. Merci de compléter l\'analyse avec la politique de rotation des tokens et une proposition de remédiation.', 'created_at' => Carbon::parse('2026-05-06 10:00:00'), 'updated_at' => Carbon::parse('2026-05-06 10:00:00')],
        ]);
    }
}