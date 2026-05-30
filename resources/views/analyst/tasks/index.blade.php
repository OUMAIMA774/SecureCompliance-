<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mes tâches — SecureCompliance </title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    @php
        $tasksToDo = $tasks->filter(fn($t) => in_array($t->status, ['ouverte', 'open']));
        $tasksProgress = $tasks->filter(fn($t) => in_array($t->status, ['en cours', 'pending']));
        $tasksReview = $tasks->filter(fn($t) => in_array($t->status, ['en révision']));
        $tasksClosed = $tasks->filter(fn($t) => in_array($t->status, ['fermée', 'closed']));
    @endphp

    <style>
        :root{
            --sidebar-w:256px;--bg:#f0f4f9;--surface:#fff;--border:#e2e8f2;--border2:#eef1f7;
            --text:#0f1d35;--muted:#64748b;--faint:#94a3b8;--sidebar-bg:#0d1626;
            --accent:#2563eb;--accent-lt:#eff6ff;--green:#16a34a;--green-lt:#f0fdf4;
            --red:#dc2626;--red-lt:#fef2f2;--amber:#d97706;--amber-lt:#fffbeb;
            --violet:#7c3aed;--violet-lt:#f5f3ff;--r:16px;--r-sm:10px;
            --shadow:0 1px 3px rgba(15,29,53,.06),0 8px 24px rgba(15,29,53,.05);
        }

        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg);color:var(--text);min-height:100vh}
        .layout{display:flex;min-height:100vh}

        .sidebar{width:var(--sidebar-w);background:var(--sidebar-bg);position:fixed;inset:0 auto 0 0;display:flex;flex-direction:column;z-index:100}
        .sidebar-head{padding:22px 20px 18px;border-bottom:1px solid rgba(255,255,255,.06)}
        .brand{display:flex;align-items:center;gap:11px;text-decoration:none}
        .brand-ico{width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#2563eb,#1e40af);display:flex;align-items:center;justify-content:center;box-shadow:0 0 18px rgba(37,99,235,.35)}
        .brand-name{font-size:.92rem;font-weight:800;color:#f8fafc;line-height:1.1}
        .brand-name small{display:block;font-size:.67rem;color:#475569;margin-top:2px;text-transform:uppercase;letter-spacing:.04em}
        .sidebar-nav{flex:1;padding:18px 12px;overflow-y:auto}
        .nav-section-label{font-size:.63rem;font-weight:700;color:#334155;text-transform:uppercase;letter-spacing:.1em;padding:0 8px;margin-bottom:8px}
        .nav-link{display:flex;align-items:center;gap:10px;padding:9px 10px;border-radius:var(--r-sm);color:#94a3b8;text-decoration:none;font-size:.84rem;font-weight:600;margin-bottom:2px;transition:.15s}
        .nav-link:hover{background:rgba(255,255,255,.06);color:#cbd5e1}
        .nav-link.active{background:rgba(37,99,235,.2);color:#93c5fd;border:1px solid rgba(37,99,235,.25)}
        .nav-pill{margin-left:auto;min-width:22px;height:20px;padding:0 7px;border-radius:999px;background:rgba(37,99,235,.25);color:#93c5fd;font-family:'JetBrains Mono',monospace;font-size:.62rem;font-weight:800;display:flex;align-items:center;justify-content:center}
        .sidebar-foot{padding:14px 12px 16px;border-top:1px solid rgba(255,255,255,.05)}
        .user-block{display:flex;align-items:center;gap:10px;padding:10px;background:rgba(255,255,255,.04);border:1px solid rgba(255,255,255,.06);border-radius:var(--r-sm);text-decoration:none;margin-bottom:8px}
        .user-av{width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,rgba(37,99,235,.4),rgba(124,58,237,.3));display:flex;align-items:center;justify-content:center;font-family:'JetBrains Mono',monospace;font-size:.62rem;font-weight:700;color:#93c5fd}
        .user-name{font-size:.82rem;font-weight:700;color:#f1f5f9}
        .user-role{font-size:.65rem;color:#475569;text-transform:uppercase;letter-spacing:.06em}
        .logout-btn{width:100%;display:flex;align-items:center;justify-content:center;gap:8px;padding:10px 14px;border-radius:10px;background:rgba(220,38,38,.1);border:1px solid rgba(220,38,38,.18);color:#fca5a5;font-size:.8rem;font-weight:700;cursor:pointer;font-family:inherit}
        .logout-btn svg{width:14px;height:14px}

        .content{margin-left:var(--sidebar-w);width:calc(100% - var(--sidebar-w));min-height:100vh}
        .topbar{position:sticky;top:0;z-index:50;height:58px;padding:0 28px;display:flex;align-items:center;gap:14px;background:rgba(240,244,249,.92);backdrop-filter:blur(16px);border-bottom:1px solid var(--border)}
        .topbar-title{font-size:.9rem;font-weight:800}
        .topbar-spacer{flex:1}
        .topbar-time{font-family:'JetBrains Mono',monospace;font-size:.72rem;color:var(--faint);background:var(--surface);border:1px solid var(--border);border-radius:8px;padding:5px 11px}
        .live-dot{display:inline-block;width:7px;height:7px;border-radius:50%;background:#22c55e;box-shadow:0 0 0 2px rgba(34,197,94,.25);margin-right:6px}

        .page-body{padding:28px 28px 72px}
        .page-header{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;margin-bottom:24px}
        .page-eyebrow{font-family:'JetBrains Mono',monospace;font-size:.65rem;font-weight:700;color:var(--accent);letter-spacing:.1em;text-transform:uppercase;margin-bottom:6px}
        .page-h1{font-size:1.75rem;font-weight:800;letter-spacing:-.03em}
        .page-sub{margin-top:6px;color:var(--muted);font-size:.84rem;font-weight:500}

        .kpi-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:20px}
        .kpi{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);padding:18px;box-shadow:var(--shadow);position:relative;overflow:hidden}
        .kpi::before{content:"";position:absolute;top:0;left:0;right:0;height:3px}
        .kpi.blue::before{background:var(--accent)}
        .kpi.amber::before{background:var(--amber)}
        .kpi.violet::before{background:var(--violet)}
        .kpi.green::before{background:var(--green)}
        .kpi-label{font-size:.7rem;color:var(--muted);font-weight:800;text-transform:uppercase;letter-spacing:.07em}
        .kpi-value{margin-top:12px;font-size:2rem;font-weight:800;line-height:1}
        .kpi-sub{margin-top:6px;color:var(--faint);font-size:.74rem}

        .toolbar{display:flex;align-items:center;justify-content:space-between;gap:14px;margin-bottom:14px;flex-wrap:wrap}
        .search-box{position:relative;width:360px;max-width:100%}
        .search-box svg{position:absolute;top:50%;left:12px;transform:translateY(-50%);color:var(--faint)}
        .search-box input{width:100%;padding:10px 12px 10px 38px;border-radius:12px;border:1px solid var(--border);background:var(--surface);font-family:inherit;font-size:.84rem;outline:none;box-shadow:var(--shadow)}
        .filters{display:flex;gap:8px;flex-wrap:wrap}
        .filter-btn{padding:8px 13px;border-radius:10px;border:1px solid var(--border);background:var(--surface);color:var(--muted);font-family:inherit;font-size:.78rem;font-weight:800;cursor:pointer}
        .filter-btn.active{background:var(--accent);color:white;border-color:var(--accent)}

        .table-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow);overflow-x:auto}
        table{width:100%;min-width:980px;border-collapse:collapse;table-layout:fixed}
        thead{background:#f8fafc;border-bottom:1px solid var(--border)}
        th{padding:13px 16px;text-align:left;font-size:.68rem;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;font-weight:800;white-space:nowrap}
        td{padding:14px 16px;border-bottom:1px solid var(--border2);font-size:.84rem;vertical-align:middle}
        tbody tr:hover{background:#f8fafc}

        th:nth-child(1),td:nth-child(1){width:270px}
        th:nth-child(2),td:nth-child(2){width:240px}
        th:nth-child(3),td:nth-child(3){width:130px}
        th:nth-child(4),td:nth-child(4){width:130px}
        th:nth-child(5),td:nth-child(5){width:140px}
        th:nth-child(6),td:nth-child(6){width:110px;text-align:center}

        .task-title{font-weight:800;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .task-sub{margin-top:3px;font-size:.72rem;color:var(--faint);font-family:'JetBrains Mono',monospace}
        .analysis-title{font-weight:700;color:var(--muted);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
        .badge{display:inline-flex;align-items:center;gap:6px;padding:4px 10px;border-radius:999px;font-size:.72rem;font-weight:800;white-space:nowrap}
        .badge-blue{background:var(--accent-lt);color:#1e40af}
        .badge-amber{background:var(--amber-lt);color:#92400e}
        .badge-violet{background:var(--violet-lt);color:#4c1d95}
        .badge-green{background:var(--green-lt);color:#166534}
        .badge-red{background:var(--red-lt);color:#991b1b}
        .detail-btn{display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;border-radius:9px;background:var(--accent-lt);color:#1d4ed8;text-decoration:none;font-size:.75rem;font-weight:800;border:1px solid #dbeafe}
        .detail-btn:hover{background:#dbeafe}
        .empty{padding:46px 20px;text-align:center;color:var(--faint);font-weight:700}
        #noResults{display:none;padding:34px;text-align:center;color:var(--faint);font-weight:700}

        @media(max-width:1000px){
            .kpi-grid{grid-template-columns:repeat(2,1fr)}
            .sidebar{display:none}
            .content{margin-left:0;width:100%}
        }

        @media(max-width:650px){
            .kpi-grid{grid-template-columns:1fr}
            .page-body{padding:22px 16px 60px}
        }
    </style>
</head>

<body>
<div class="layout">

    <aside class="sidebar">
        <div class="sidebar-head">
            <a href="{{ route('dashboard') }}" class="brand">
                <div class="brand-ico">
                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="17" fill="none" stroke="#fff" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <div class="brand-name">
                    SecureCompliance
                    <small>Analyst Console</small>
                </div>
            </a>
        </div>

        <nav class="sidebar-nav">
            <p class="nav-section-label">Navigation</p>

            <a href="{{ route('dashboard') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Tableau de bord
            </a>

            <a href="{{ route('analyst.tasks.index') }}" class="nav-link active">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                Mes tâches
               @php
    $activeTasksCount =
        $tasksToDo->count() +
        $tasksProgress->count() +
        $tasksReview->count();
@endphp

@if($activeTasksCount > 0)
    <span class="nav-pill">{{ $activeTasksCount }}</span>
@endif
            </a>

            <a href="{{ route('analyses.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Analyses
            </a>

            <a href="{{ route('analyst.alerts.index') }}" class="nav-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                Alertes
            </a>

            
        </nav>

        <div class="sidebar-foot">
            <a href="{{ route('profile.edit') }}" class="user-block">
                <div class="user-av">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</div>
                <div>
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Analyste</div>
                </div>
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/>
                        <line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Déconnexion
                </button>
            </form>
        </div>
    </aside>

    <main class="content">
        <header class="topbar">
            <div class="topbar-title">Mes tâches</div>
            <div class="topbar-spacer"></div>
            <div class="topbar-time">
                <span class="live-dot"></span>{{ now()->format('d/m/Y · H:i') }}
            </div>
        </header>

        <section class="page-body">
            <div class="page-header">
                <div>
                    <div class="page-eyebrow">Traitement analyste</div>
                    <h1 class="page-h1">Mes tâches</h1>
                    <p class="page-sub">Liste des tâches de révision assignées par l’auditeur.</p>
                </div>
            </div>

            <div class="kpi-grid">
                <div class="kpi blue">
                    <div class="kpi-label">À traiter</div>
                    <div class="kpi-value">{{ $tasksToDo->count() }}</div>
                    <div class="kpi-sub">Tâches ouvertes</div>
                </div>

                <div class="kpi amber">
                    <div class="kpi-label">En cours</div>
                    <div class="kpi-value">{{ $tasksProgress->count() }}</div>
                    <div class="kpi-sub">Traitement en cours</div>
                </div>

                <div class="kpi violet">
                    <div class="kpi-label">En révision</div>
                    <div class="kpi-value">{{ $tasksReview->count() }}</div>
                    <div class="kpi-sub">Réponse envoyée</div>
                </div>

               
            </div>

            <div class="toolbar">
                <div class="search-box">
                    <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8"/>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"/>
                    </svg>
                    <input type="text" id="searchInput" placeholder="Rechercher une tâche ou une analyse...">
                </div>

                <div class="filters">
    <button class="filter-btn active" onclick="filterTasks('nouvelle', this)">
        Nouvelles tâches
    </button>

    <button class="filter-btn" onclick="filterTasks('renvoyee', this)">
        Tâches renvoyées
    </button>
</div>
            </div>

            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>Tâche</th>
                            <th>Analyse concernée</th>
                            <th>Priorité</th>
                            <th>Statut</th>
                            <th>Date</th>
                            <th>Détail</th>
                        </tr>
                    </thead>

                    <tbody id="tasksBody">
                        @forelse($tasks->whereNotIn('status', ['fermée', 'closed']) as $task)
                            @php
                                $statusRaw = strtolower($task->status ?? '');
                                $statusKey = match($statusRaw) {
                                    'open' => 'ouverte',
                                    'pending' => 'en cours',
                                    'closed' => 'fermée',
                                    default => $statusRaw,
                                };

                                $statusLabel = match($statusKey) {
                                    'ouverte' => 'À traiter',
                                    'en cours' => 'En cours',
                                    'en révision' => 'En révision',
                                    'fermée' => 'Clôturée',
                                    default => ucfirst($task->status),
                                };

                                $statusClass = match($statusKey) {
                                    'ouverte' => 'badge-blue',
                                    'en cours' => 'badge-amber',
                                    'en révision' => 'badge-violet',
                                    'fermée' => 'badge-green',
                                    default => 'badge-blue',
                                };

                                $priorityRaw = strtolower($task->priority ?? '');
                                $priorityLabel = match($priorityRaw) {
                                    'haute', 'high' => 'Haute',
                                    'moyenne', 'medium' => 'Moyenne',
                                    'basse', 'low' => 'Basse',
                                    default => ucfirst($task->priority ?? '—'),
                                };

                                $priorityClass = match($priorityRaw) {
                                    'haute', 'high' => 'badge-red',
                                    'moyenne', 'medium' => 'badge-amber',
                                    'basse', 'low' => 'badge-green',
                                    default => 'badge-blue',
                                };
                            @endphp

                            @php
    $taskType = 'revision';

    if ($task->admin_feedback) {
        $taskType = 'renvoyee';
    } elseif (
        in_array($statusKey, ['ouverte', 'en cours'])
        && empty($task->analyst_response)
    ) {
        $taskType = 'nouvelle';
    }
@endphp
<tr
    data-type="{{ $taskType }}"
    data-search="{{ strtolower($task->title.' '.($task->analysis->title ?? '')) }}"
>
                                <td>
                                    <div class="task-title" title="{{ $task->title }}">{{ $task->title }}</div>
                                    <div class="task-sub">#{{ $task->id }}</div>
                                </td>

                                <td>
                                    <div class="analysis-title" title="{{ $task->analysis->title ?? 'Analyse supprimée' }}">
                                        {{ $task->analysis->title ?? 'Analyse supprimée' }}
                                    </div>
                                </td>

                                <td>
                                    <span class="badge {{ $priorityClass }}">{{ $priorityLabel }}</span>
                                </td>

                                <td>
                                    <span class="badge {{ $statusClass }}">{{ $statusLabel }}</span>
                                </td>

                                <td>
                                    <span style="font-family:'JetBrains Mono',monospace;font-size:.74rem;color:var(--muted)">
                                        {{ $task->created_at ? $task->created_at->format('d/m/Y H:i') : '—' }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('analyst.tasks.show', $task->id) }}" class="detail-btn">
                                        Voir
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6">
                                    <div class="empty">Aucune tâche assignée pour le moment.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div id="noResults">
                    Aucune tâche ne correspond à votre recherche.
                </div>
            </div>
        </section>
    </main>
</div>

<script>
    let currentType = 'nouvelle';

    function filterTasks(type, button) {
        currentType = type;

        document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        applyFilters();
    }

    document.getElementById('searchInput').addEventListener('input', applyFilters);

    function applyFilters() {
        const q = document.getElementById('searchInput').value.toLowerCase().trim();
        const rows = document.querySelectorAll('#tasksBody tr[data-type]');
        let visible = 0;

        rows.forEach(row => {
            const type = row.dataset.type || '';
            const search = row.dataset.search || '';

            const matchType = type === currentType;
            const matchSearch = !q || search.includes(q);

            row.style.display = matchType && matchSearch ? '' : 'none';

            if (matchType && matchSearch) visible++;
        });

        document.getElementById('noResults').style.display =
            visible === 0 && rows.length > 0 ? 'block' : 'none';
    }

    applyFilters();
</script>
</body>
</html>