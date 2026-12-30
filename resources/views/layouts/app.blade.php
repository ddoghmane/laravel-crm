blade
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'CRM Nova Pro') - CRM Nova Pro</title>

    @vite('resources/css/app.css')
</head>

<body class="crm-body">

<div class="crm-shell">

    <!-- Navigation latérale -->
    <aside class="crm-sidebar">

        <a href="{{ route('dashboard') }}" class="crm-brand">
            <div class="crm-brand-icon">N</div>
            <div>
                <span class="crm-brand-name">Nova Pro</span>
                <span class="crm-brand-caption">CUSTOMER RELATIONSHIP</span>
            </div>
        </a>

        <div class="crm-sidebar-section">
            <p class="crm-nav-label">ESPACE DE TRAVAIL</p>

            <nav class="crm-nav">
                <a href="{{ route('dashboard') }}"
                   class="crm-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span class="crm-nav-icon">◫</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('clients.index') }}"
                   class="crm-nav-link {{ request()->routeIs('clients.*') ? 'active' : '' }}">
                    <span class="crm-nav-icon">♙</span>
                    <span>Clients</span>
                </a>

                <a href="{{ route('prospects.index') }}"
                   class="crm-nav-link {{ request()->routeIs('prospects.*') ? 'active' : '' }}">
                    <span class="crm-nav-icon">◎</span>
                    <span>Prospects</span>
                </a>

                <a href="{{ route('activites.index') }}"
                   class="crm-nav-link {{ request()->routeIs('activites.*') ? 'active' : '' }}">
                    <span class="crm-nav-icon">▣</span>
                    <span>Activités</span>
                </a>
            </nav>
        </div>

        <div class="crm-sidebar-section">
            <p class="crm-nav-label">ANALYSE</p>

            <nav class="crm-nav">
                <a href="{{ route('rapports.index') }}"
                   class="crm-nav-link {{ request()->routeIs('rapports.*') ? 'active' : '' }}">
                    <span class="crm-nav-icon">▥</span>
                    <span>Rapports</span>
                </a>
            </nav>
        </div>

        <div class="crm-sidebar-section">
            <p class="crm-nav-label">CONFIGURATION</p>

            <nav class="crm-nav">
                <a href="{{ route('parametres.index') }}"
                   class="crm-nav-link {{ request()->routeIs('parametres.*') ? 'active' : '' }}">
                    <span class="crm-nav-icon">⚙</span>
                    <span>Paramètres</span>
                </a>

                <a href="{{ route('profile.edit') }}"
                   class="crm-nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <span class="crm-nav-icon">♙</span>
                    <span>Mon profil</span>
                </a>
            </nav>
        </div>

        <div class="crm-sidebar-bottom">
            <div class="crm-user-card">
                <div class="crm-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="crm-user-info">
                    <span class="crm-user-name">{{ auth()->user()->name }}</span>
                    <span class="crm-user-role">Compte connecté</span>
                </div>

                <span class="crm-online-indicator"></span>
            </div>

            <p class="crm-sidebar-version">CRM Nova Pro · Version 1.0</p>
        </div>

    </aside>

    <!-- Zone principale -->
    <div class="crm-main">

        <!-- Barre supérieure -->
        <header class="crm-topbar">
            <div class="crm-breadcrumb">
                <span class="crm-breadcrumb-muted">Nova Pro</span>
                <span class="crm-breadcrumb-separator">/</span>
                <span class="crm-breadcrumb-current">@yield('breadcrumb', 'Dashboard')</span>
            </div>

            <div class="crm-topbar-right">
                <span class="crm-topbar-date">{{ now()->translatedFormat('l d F Y') }}</span>

                <div class="crm-topbar-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Navigation mobile -->
        <nav class="crm-mobile-nav">
            <a href="{{ route('dashboard') }}"
               class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>

            <a href="{{ route('clients.index') }}"
               class="{{ request()->routeIs('clients.*') ? 'active' : '' }}">Clients</a>

            <a href="{{ route('prospects.index') }}"
               class="{{ request()->routeIs('prospects.*') ? 'active' : '' }}">Prospects</a>

            <a href="{{ route('activites.index') }}"
               class="{{ request()->routeIs('activites.*') ? 'active' : '' }}">Activités</a>

            <a href="{{ route('rapports.index') }}"
               class="{{ request()->routeIs('rapports.*') ? 'active' : '' }}">Rapports</a>
        </nav>

        <main class="crm-content">

            @if (session('success'))
                <div class="crm-alert crm-alert-success">
                    <span class="crm-alert-icon">✓</span>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div class="crm-alert crm-alert-error">
                    <span class="crm-alert-icon">!</span>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="crm-alert crm-alert-error">
                    <div>
                        <p class="font-semibold">Certaines informations sont incorrectes :</p>
                        <ul class="mt-2 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @hasSection('page_header')
                @yield('page_header')
            @endif

            @yield('content')

        </main>

        <footer class="crm-footer">
            <span>© {{ date('Y') }} CRM Nova Pro</span>
            <span>Gestion commerciale simplifiée</span>
        </footer>

    </div>

</div>

</body>
</html>

