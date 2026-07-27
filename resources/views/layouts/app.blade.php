<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Manajemen Kos')</title>
    <!-- Google Fonts & Font Awesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            /* Elegant Soft Slate Palette */
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --primary-light: #eff6ff;
            --sidebar-bg: #0f172a;
            --sidebar-text: #94a3b8;
            --sidebar-active: #38bdf8;
            --sidebar-active-bg: #1e293b;
            --bg-color: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --text-muted: #64748b;
            --border-color: #e2e8f0;
            
            --danger: #ef4444;
            --danger-bg: #fef2f2;
            --success: #10b981;
            --success-bg: #ecfdf5;
            --warning: #f59e0b;
            --warning-bg: #fffbeb;

            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.07), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.07), 0 4px 6px -4px rgba(0, 0, 0, 0.05);
            --radius: 10px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-size: 0.95rem;
            -webkit-font-smoothing: antialiased;
        }

        /* Layout */
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: var(--sidebar-bg);
            color: var(--sidebar-text);
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            position: sticky;
            top: 0;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-header {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            font-size: 1.25rem;
            color: #ffffff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-header i {
            color: var(--sidebar-active);
            font-size: 1.4rem;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-menu li a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: var(--sidebar-text);
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease;
        }

        .sidebar-menu li a i {
            font-size: 1.1rem;
            width: 20px;
            text-align: center;
        }

        .sidebar-menu li a:hover {
            background: var(--sidebar-active-bg);
            color: #f8fafc;
            transform: translateX(3px);
        }

        .sidebar-menu li a.active {
            background: var(--sidebar-active-bg);
            color: var(--sidebar-active);
            font-weight: 600;
            box-shadow: inset 3px 0 0 var(--sidebar-active);
        }

        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            background: var(--card-bg);
            padding: 16px 32px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 20px;
            box-shadow: var(--shadow-sm);
        }

        .user-profile-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .content-area {
            padding: 32px;
            flex: 1;
        }

        /* Form Controls & Styling */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--text-main);
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--text-main);
            background-color: #ffffff;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid transparent;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-primary {
            background: var(--primary);
            color: #ffffff;
            box-shadow: var(--shadow-sm);
        }

        .btn-primary:hover {
            background: var(--primary-hover);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: #f1f5f9;
            color: #475569;
            border-color: var(--border-color);
        }

        .btn-secondary:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        .btn-warning {
            background: #f59e0b;
            color: #ffffff;
        }

        .btn-warning:hover {
            background: #d97706;
        }

        .btn-danger {
            background: #ef4444;
            color: #ffffff;
        }

        .btn-danger:hover {
            background: #dc2626;
        }

        .btn-outline-danger {
            background: transparent;
            color: var(--danger);
            border-color: #fca5a5;
        }

        .btn-outline-danger:hover {
            background: var(--danger);
            color: #ffffff;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.8rem;
            border-radius: 6px;
        }

        /* Alerts */
        .alert {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-danger {
            background: var(--danger-bg);
            color: #991b1b;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: var(--success-bg);
            color: #065f46;
            border: 1px solid #a7f3d0;
        }

        /* Cards & Container */
        .card {
            background: var(--card-bg);
            border-radius: var(--radius);
            padding: 24px;
            border: 1px solid var(--border-color);
            box-shadow: var(--shadow-md);
            margin-bottom: 24px;
        }

        /* Tables */
        .table-responsive {
            overflow-x: auto;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            color: var(--text-main);
            background: white;
        }

        .table th,
        .table td {
            padding: 14px 18px;
            vertical-align: middle;
            border-bottom: 1px solid var(--border-color);
            text-align: left;
        }

        .table thead th {
            background-color: #f8fafc;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--text-muted);
            border-bottom: 1px solid var(--border-color);
        }

        .table tbody tr {
            transition: background 0.15s ease;
        }

        .table tbody tr:hover {
            background-color: #f1f5f9;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.775rem;
            font-weight: 600;
        }
        
        .badge-success {
            background-color: var(--success-bg);
            color: #047857;
            border: 1px solid #a7f3d0;
        }
        
        .badge-warning {
            background-color: var(--warning-bg);
            color: #b45309;
            border: 1px solid #fde68a;
        }

        .badge-danger {
            background-color: var(--danger-bg);
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .d-flex { display: flex; }
        .justify-content-between { justify-content: space-between; }
        .align-items-center { align-items: center; }
        .gap-2 { gap: 8px; }
        .gap-3 { gap: 12px; }
        
    </style>
    @stack('styles')
</head>
<body>
    @auth
        <div class="wrapper">
            <aside class="sidebar">
                <div class="sidebar-header">
                    <i class="fa-solid fa-house-user"></i>
                    <span>Kos Management</span>
                </div>
                <ul class="sidebar-menu">
                    <li>
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="fa-solid fa-chart-pie"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('kamar.index') }}" class="{{ request()->routeIs('kamar.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-bed"></i>
                            <span>Data Kamar</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('fasilitas.index') }}" class="{{ request()->routeIs('fasilitas.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-wifi"></i>
                            <span>Data Fasilitas</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('penyewa.index') }}" class="{{ request()->routeIs('penyewa.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-users"></i>
                            <span>Data Penyewa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('transaksi-sewa.index') }}" class="{{ request()->routeIs('transaksi-sewa.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-receipt"></i>
                            <span>Transaksi Sewa</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('pembayaran.index') }}" class="{{ request()->routeIs('pembayaran.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <span>Pembayaran</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('catatan-insiden.index') }}" class="{{ request()->routeIs('catatan-insiden.*') ? 'active' : '' }}">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                            <span>Catatan Insiden</span>
                        </a>
                    </li>
                </ul>
            </aside>

            <div class="main-content">
                <header class="topbar">
                    <a href="{{ route('profil.edit') }}" class="user-profile-info" style="text-decoration: none; cursor: pointer; padding: 6px 10px; border-radius: 8px; transition: background 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='transparent'">
                        <div class="avatar">
                            {{ strtoupper(substr(Auth::user()->nama ?? 'U', 0, 1)) }}
                        </div>
                        <div style="line-height: 1.2;">
                            <div style="font-weight: 600; color: var(--text-main);">{{ Auth::user()->nama }}</div>
                            <small style="color: var(--text-muted); font-size: 0.75rem; text-transform: capitalize;">
                                {{ Auth::user()->role }} &nbsp;·&nbsp; <span style="color: var(--primary);">Edit Profil</span>
                            </small>
                        </div>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" style="margin-left: 4px;">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="fa-solid fa-arrow-right-from-bracket"></i> Logout
                        </button>
                    </form>
                </header>

                <div class="content-area">
                    @yield('content')
                </div>
            </div>
        </div>
    @else
        @yield('content')
    @endauth
</body>
</html>
