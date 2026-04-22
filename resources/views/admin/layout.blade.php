<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard | ElectroMart')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Chart.js for analytics -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'inter': ['Inter', 'sans-serif'],
                    },
                    colors: {
                        'primary': '#0f172a',
                        'secondary': '#3b82f6',
                        'accent': '#10b981',
                        'dark': '#1e293b',
                        'light': '#f8fafc',
                    },
                    animation: {
                        'slideIn': 'slideIn 0.3s ease-in-out',
                        'slideOut': 'slideOut 0.3s ease-in-out',
                        'fadeIn': 'fadeIn 0.3s ease-in',
                    },
                    keyframes: {
                        slideIn: {
                            'from': {
                                transform: 'translateX(-100%)'
                            },
                            'to': {
                                transform: 'translateX(0)'
                            }
                        },
                        slideOut: {
                            'from': {
                                transform: 'translateX(0)'
                            },
                            'to': {
                                transform: 'translateX(-100%)'
                            }
                        },
                        fadeIn: {
                            'from': {
                                opacity: '0'
                            },
                            'to': {
                                opacity: '1'
                            }
                        }
                    }
                }
            }
        }
    </script>

    <style>
        * {
            font-family: 'Inter', sans-serif;
        }

        /* Smooth scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        :root {
            color-scheme: light;
        }

        body {
            background:
                radial-gradient(circle at top right, rgba(59, 130, 246, 0.08), transparent 24%),
                linear-gradient(180deg, #eef4ff 0%, #f8fbff 35%, #f3f6fb 100%);
        }


        /* ............. */
        
        /* ........... */
/* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            height: 100vh;
            width: 80px;
            background:
                linear-gradient(180deg, rgba(15, 23, 42, 0.98) 0%, rgba(30, 41, 59, 0.98) 48%, rgba(15, 23, 42, 0.99) 100%);
            box-shadow: 0 28px 60px rgba(2, 6, 23, 0.28);
            transition: width 0.3s cubic-bezier(0.4, 0, 0.2, 1), transform 0.3s ease;
            z-index: 50;
            overflow-x: hidden;
            overflow-y: auto;
            border-right: 1px solid rgba(148, 163, 184, 0.14);
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar::-webkit-scrollbar {
            display: none;
        }

        .sidebar:hover {
            width: 280px;
        }

        .main-content {
            margin-left: 80px;
            min-height: 100vh;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .sidebar:hover~.main-content {
            margin-left: 280px;
        }

        .nav-item {
            transition: all 0.3s ease;
            justify-content: center;
            padding: 12px;
        }

        .sidebar:hover .nav-item {
            justify-content: flex-start;
            padding: 12px 16px;
        }

        .nav-item:hover {
            transform: translateX(4px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            box-shadow: 0 10px 24px rgba(37, 99, 235, 0.38);
        }

        .sidebar-backdrop {
            background: rgba(15, 23, 42, 0.45);
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }

        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        .sidebar-text {
            opacity: 0;
            visibility: hidden;
            max-width: 0;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity 0.2s ease, visibility 0.2s ease, max-width 0.2s ease;
        }

        .sidebar:hover .sidebar-text {
            opacity: 1;
            visibility: visible;
            max-width: 220px;
        }

        .sidebar-brand {
            justify-content: center;
            transition: all 0.3s ease;
        }

        .sidebar:hover .sidebar-brand {
            justify-content: flex-start;
        }

        .profile-block {
            justify-content: center;
        }

        .sidebar:hover .profile-block {
            justify-content: flex-start;
        }

        /* Card hover effect */
        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.1);
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #0f172a 0%, #3b82f6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* Stat card gradient */
        .stat-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border: 1px solid #e2e8f0;
        }

        /* Button effects */
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px rgba(59, 130, 246, 0.3);
        }

        .btn-primary:active {
            transform: translateY(0);
        }

        /* Table styling */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .table-row {
            transition: all 0.2s ease;
            border-bottom: 1px solid #e2e8f0;
        }

        .table-row:hover {
            background-color: #f8fafc;
        }

        .page-shell {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .page-header {
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
        }

        .page-title {
            font-size: 1.7rem;
            line-height: 1.1;
            font-weight: 600;
            /* color: #0f172a; */
            color: #052266;
            letter-spacing: -0.03em;
        }

        .page-subtitle {
            margin-top: 0.5rem;
            max-width: 46rem;
            font-size: 0.975rem;
            line-height: 1.6;
            color: #64748b;
        }

        .admin-panel {
            border-radius: 1.5rem;
            border: 1px solid rgba(226, 232, 240, 0.95);
            background: rgba(255, 255, 255, 0.88);
            box-shadow: 0 18px 40px rgba(15, 23, 42, 0.08);
            backdrop-filter: blur(18px);
        }

        .panel-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1.5rem 1.5rem 0;
        }

        .panel-title {
            font-size: 1.125rem;
            font-weight: 700;
            color: #0f172a;
        }

        .panel-subtitle {
            margin-top: 0.35rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .panel-body {
            padding: 1.5rem;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .toolbar-group {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-secondary {
            border: 1px solid rgba(148, 163, 184, 0.3);
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            color: #e2e8f0;
            transition: all 0.25s ease;
        }

        .btn-secondary:hover {
            border-color: #3b82f6;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        .btn-danger {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            transition: all 0.25s ease;
        }

        .btn-danger:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 18px rgba(220, 38, 38, 0.24);
        }

        .btn-soft {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border-radius: 1rem;
            padding: 0.85rem 1.15rem;
            font-size: 0.92rem;
            font-weight: 700;
        }

        .admin-alert {
            border-radius: 1.25rem;
            border: 1px solid;
            padding: 1rem 1.25rem;
            font-size: 0.95rem;
            font-weight: 600;
        }

        .alert-success {
            border-color: #bbf7d0;
            background: #f0fdf4;
            color: #166534;
        }

        .alert-danger {
            border-color: #fecaca;
            background: #fef2f2;
            color: #991b1b;
        }

        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 760px;
        }

        .admin-table thead th {
            position: sticky;
            top: 0;
            z-index: 5;
            padding: 1rem 1.25rem;
            background: linear-gradient(180deg, #accff1 0%, #f1f5f9 100%);
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #194789;
            border-bottom: 1px solid #e2e8f0;
            text-align: center;
            vertical-align: middle;
        }

        /* linear-gradient(180deg, #accff1 0%, #f1f5f9 100%) */

        .admin-table thead th:first-child {
            border-top-left-radius: 1rem;
        }

        .admin-table thead th:last-child {
            border-top-right-radius: 1rem;
        }

        .admin-table tbody td {
            padding: 1.15rem 1.25rem;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: middle;
            font-size: 0.92rem;
            text-align: center;
            vertical-align: middle;
        }

        .admin-table tbody tr {
            transition: background-color 0.2s ease, transform 0.2s ease;
        }

        .admin-table tbody tr:nth-child(even) {
            background: rgba(248, 250, 252, 0.65);
        }

        .admin-table tbody tr:hover {
            background: rgba(248, 250, 252, 0.85);
        }

        .admin-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.35rem;
            border-radius: 9999px;
            padding: 0.4rem 0.75rem;
            font-size: 0.74rem;
            font-weight: 700;
            line-height: 1;
        }

        .badge-neutral {
            background: #e2e8f0;
            color: #334155;
        }

        .badge-primary {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .badge-success {
            background: #dcfce7;
            color: #166534;
        }

        .badge-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background: #fee2e2;
            color: #b91c1c;
        }

        .form-grid {
            display: grid;
            gap: 1.5rem;
        }

        .form-grid.two-col {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .form-section {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }

        .field-group {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .field-label {
            font-size: 0.9rem;
            font-weight: 700;
            color: #334155;
        }

        .field-help {
            font-size: 0.82rem;
            color: #64748b;
        }

        .field-input,
        .field-select,
        .field-textarea {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #cbd5e1;
            background: rgba(248, 250, 252, 0.95);
            color: #0f172a;
            padding: 0.95rem 1rem;
            font-size: 0.95rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .field-input:focus,
        .field-select:focus,
        .field-textarea:focus {
            outline: none;
            border-color: #60a5fa;
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .field-error {
            border-color: #f87171 !important;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        .field-message {
            font-size: 0.82rem;
            color: #dc2626;
        }

        .checkbox-card {
            display: flex;
            align-items: flex-start;
            gap: 0.85rem;
            border-radius: 1rem;
            border: 1px solid #dbe2ea;
            background: rgba(248, 250, 252, 0.9);
            padding: 1rem;
            transition: all 0.2s ease;
        }

        .checkbox-card:hover {
            border-color: #93c5fd;
            background: #f8fbff;
        }

        .action-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.9rem;
            border: 1px solid #e2e8f0;
            background: white;
            color: #475569;
            transition: all 0.2s ease;
        }

        .action-icon:hover {
            transform: translateY(-1px);
            border-color: #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .action-icon.danger:hover {
            border-color: #fecaca;
            background: #fef2f2;
            color: #dc2626;
        }

        .action-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            border-radius: 0.85rem;
            border: 1px solid #e2e8f0;
            background: white;
            width: 2.5rem;
            height: 2.5rem;
            padding: 0;
            font-size: 0.9rem;
            font-weight: 700;
            color: #475569;
            transition: all 0.2s ease;
        }

        .action-pill:hover {
            transform: translateY(-1px);
            border-color: #bfdbfe;
            background: #eff6ff;
            color: #1d4ed8;
        }

        .action-pill.danger:hover {
            border-color: #fecaca;
            background: #fef2f2;
            color: #dc2626;
        }

        .table-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .table-search {
            position: relative;
            width: min(100%, 24rem);
        }

        .table-search-input {
            width: 100%;
            border-radius: 1rem;
            border: 1px solid #cbd5e1;
            background: rgba(248, 250, 252, 0.96);
            padding: 0.9rem 1rem 0.9rem 2.9rem;
            font-size: 0.92rem;
            color: #0f172a;
            transition: all 0.2s ease;
        }

        .table-search-input:focus {
            outline: none;
            border-color: #60a5fa;
            background: white;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.12);
        }

        .table-search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .table-meta {
            font-size: 0.88rem;
            color: #64748b;
        }

        .table-shell {
            position: relative;
        }

        .table-scroll {
            overflow-x: auto;
            overflow-y: auto;
            max-height: 70vh;
            border-radius: 1rem;
        }

        .sort-button {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            border: 0;
            background: transparent;
            padding: 0;
            font: inherit;
            color: inherit;
            cursor: pointer;
        }

        .sort-icons {
            display: inline-flex;
            flex-direction: column;
            line-height: 0.7;
            color: #94a3b8;
            font-size: 0.6rem;
        }

        .sort-button.active-asc .sort-icons .asc,
        .sort-button.active-desc .sort-icons .desc {
            color: #2563eb;
        }

        .truncate-cell {
            max-width: 220px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .table-loading {
            display: none;
            position: absolute;
            inset: 0;
            z-index: 6;
            border-radius: 1rem;
            background: rgba(255, 255, 255, 0.68);
            backdrop-filter: blur(2px);
            padding: 1rem;
        }

        .table-loading.visible {
            display: block;
        }

        .skeleton-row {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.75rem;
            margin-bottom: 0.75rem;
        }

        .skeleton-line {
            height: 3rem;
            border-radius: 0.9rem;
            background: linear-gradient(90deg, #e2e8f0 25%, #f8fafc 37%, #e2e8f0 63%);
            background-size: 400% 100%;
            animation: shimmer 1.4s ease infinite;
        }

        .table-empty {
            display: none;
            padding: 3.5rem 1.5rem;
            text-align: center;
            color: #64748b;
        }

        .table-empty.visible {
            display: block;
        }

        .table-empty i {
            font-size: 2.8rem;
            color: #cbd5e1;
        }

        @keyframes shimmer {
            0% {
                background-position: 100% 0;
            }

            100% {
                background-position: -100% 0;
            }
        }

        .avatar-tile {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 3rem;
            height: 3rem;
            border-radius: 1rem;
            background: linear-gradient(135deg, #60a5fa 0%, #2563eb 100%);
            color: white;
            font-weight: 800;
            box-shadow: 0 12px 24px rgba(37, 99, 235, 0.22);
        }

        .pagination-shell nav>div:first-child {
            display: none;
        }

        .pagination-shell nav>div:last-child {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            font-size: 0.9rem;
            color: #64748b;
        }

        .pagination-shell nav svg {
            width: 1rem;
            height: 1rem;
        }

        .pagination-shell nav span[aria-current="page"] span,
        .pagination-shell nav a,
        .pagination-shell nav span[aria-disabled="true"] span {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 2.5rem;
            height: 2.5rem;
            padding: 0 0.85rem;
            border-radius: 0.85rem;
            border: 1px solid #dbe2ea;
            background: white;
            font-weight: 700;
        }

        .pagination-shell nav span[aria-current="page"] span {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border-color: #2563eb;
            color: white;
        }

        .pagination-shell nav a:hover {
            background: #eff6ff;
            border-color: #93c5fd;
            color: #1d4ed8;
        }

        /* Status indicator */
        .status-dot {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: .5;
            }
        }

        @media (max-width: 1023px) {
            .sidebar {
                width: 272px;
            }

            .sidebar:hover {
                width: 272px;
            }

            .main-content {
                margin-left: 0;
            }

            .sidebar:hover~.main-content {
                margin-left: 0;
            }

            .nav-item {
                justify-content: flex-start;
                padding: 12px 16px;
            }

            .sidebar-text {
                opacity: 1;
                visibility: visible;
                max-width: 220px;
            }

            .sidebar-brand,
            .profile-block {
                justify-content: flex-start;
            }
        }

        @media (max-width: 768px) {
            .page-title {
                font-size: 1.65rem;
            }

            .panel-header,
            .panel-body {
                padding: 1.25rem;
            }

            .form-grid.two-col {
                grid-template-columns: minmax(0, 1fr);
            }

            .table-toolbar {
                align-items: stretch;
            }

            .table-search {
                width: 100%;
            }
        }
    </style>

    @yield('styles')
</head>

<body class="bg-slate-100 text-slate-800">
    <div id="sidebarBackdrop" class="sidebar-backdrop fixed inset-0 z-40 lg:hidden"></div>
    <!-- Sidebar -->
    <aside id="adminSidebar" class="sidebar fixed left-0 top-0 flex h-screen -translate-x-full flex-col lg:translate-x-0">
        <!-- Logo -->
        <div class="sidebar-brand flex items-center border-b border-white/10 px-6 py-6">
            <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-blue-400 to-blue-600 flex items-center justify-center text-white shadow-lg shadow-blue-900/30">
                <i class="fas fa-bolt text-sm"></i>
            </div>
            <div class="sidebar-text ml-3">
                <span class="block font-bold text-lg text-white">ElectroMart</span>
                <span class="block text-xs text-slate-400">Admin Panel</span>
            </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}" class="nav-item active flex items-center space-x-4 rounded-2xl text-white">
                <i class="fas fa-chart-line flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Dashboard</span>
            </a>

            <!-- Users - Only show if user has permission -->
            @canany(['view users', 'create user', 'edit user', 'delete user'])
            <a href="{{ route('admin.users.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-users flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Users</span>
            </a>
            @endcanany

            <!-- Roles - Only show if user has permission -->
            @canany(['view roles', 'create role', 'edit role', 'delete role'])
            <a href="{{ route('admin.roles.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-shield-alt flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Roles</span>
            </a>
            @endcanany

            <!-- Products - Only show if user has permission -->
            @canany(['view products', 'create product', 'edit product', 'delete product'])
            <a href="{{ route('admin.products.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-box flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Products</span>
            </a>
            @endcanany

            <!-- Orders - Only show if user has permission -->
            @can('view orders')
            <a href="{{ route('admin.orders.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-shopping-cart flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Orders</span>
            </a>
            @endcan

            <!-- Categories - Only show if user has permission -->
            @canany(['view categories', 'create category', 'edit category', 'delete category'])
            <a href="{{ route('admin.categories.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-tags flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Categories</span>
            </a>
            @endcanany

            <!-- Hero Banners - Only show if user has permission -->
            @canany(['view banner', 'create banner', 'edit banner', 'delete banner'])
            <a href="{{ route('admin.hero-banners.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-images flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Hero Banners</span>
            </a>
            @endcanany

            <!-- Vendor Requests - Only show if user has permission -->
            @canany(['view vendor requests', 'approve vendor requests', 'reject vendor requests'])
            <a href="{{ route('admin.vendor-requests.index') }}" class="nav-item flex items-center space-x-4 rounded-2xl text-slate-300 hover:bg-white/8 hover:text-white">
                <i class="fas fa-store flex-shrink-0 text-lg"></i>
                <span class="sidebar-text font-semibold whitespace-nowrap">Vendor Requests</span>
            </a>
            @endcanany
        </nav>

        <!-- User Profile in Sidebar -->
        <div class="border-t border-white/10 p-4 space-y-2">
            <div class="profile-block flex items-center space-x-3 px-2 py-2">
                <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-slate-800 flex items-center justify-center text-white flex-shrink-0 ring-2 ring-white/10">
                    <i class="fas fa-user text-sm"></i>
                </div>
                <div class="sidebar-text flex-1 min-w-0">
                    <p class="font-semibold text-sm truncate text-white">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-slate-400 truncate">{{ ucfirst(Auth::user()->getRoleNames()->first() ?? 'User') }}</p>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="w-full">
                @csrf
                <button type="submit" class="w-full nav-item flex items-center space-x-4 rounded-2xl text-rose-300 hover:bg-rose-500/10 hover:text-rose-200">
                    <i class="fas fa-sign-out-alt flex-shrink-0 text-lg"></i>
                    <span class="sidebar-text font-semibold whitespace-nowrap">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-gradient-to-r from-white/92 via-slate-50/92 to-blue-50/88 shadow-[0_10px_30px_rgba(15,23,42,0.08)] backdrop-blur-xl">
            <div class="flex flex-col gap-4 px-4 py-4 sm:px-6 lg:flex-row lg:items-center lg:justify-between">
                <!-- Left Section - Search -->
                <div class="flex flex-1 items-center gap-3 lg:max-w-xl">
                    <button id="sidebarToggle" type="button" class="inline-flex h-11 w-11 items-center justify-center rounded-2xl border border-slate-200 bg-white/90 text-slate-700 shadow-sm transition hover:border-blue-300 hover:text-slate-900 lg:hidden">
                        <i class="fas fa-bars"></i>
                    </button>
                    <div class="relative w-full">
                        <input
                            type="text"
                            id="admin-search"
                            placeholder="Search users, products, orders..."
                            class="w-full rounded-2xl border border-slate-200/90 bg-white/85 py-3 pl-11 pr-4 text-sm text-slate-700 outline-none shadow-inner transition focus:border-blue-400 focus:bg-white focus:ring-4 focus:ring-blue-100"
                            autocomplete="off">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>

                        <!-- Search Results Dropdown -->
                        <div id="admin-search-results" class="absolute z-50 mt-2 w-full max-h-96 overflow-y-auto rounded-2xl border border-slate-200 bg-white shadow-xl hidden">
                            <!-- Loading State -->
                            <div id="admin-search-loading" class="flex items-center justify-center py-4 text-sm text-slate-500 hidden">
                                <i class="fas fa-spinner fa-spin mr-2"></i> Searching...
                            </div>

                            <!-- Results Content -->
                            <div id="admin-search-content" class="p-2">
                                <!-- Users Section -->
                                <div id="admin-users-section" class="mb-3 hidden">
                                    <h3 class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">Users</h3>
                                    <div id="admin-users-list" class="space-y-1"></div>
                                </div>

                                <!-- Products Section -->
                                <div id="admin-products-section" class="mb-3 hidden">
                                    <h3 class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">Products</h3>
                                    <div id="admin-products-list" class="space-y-1"></div>
                                </div>

                                <!-- Orders Section -->
                                <div id="admin-orders-section" class="mb-3 hidden">
                                    <h3 class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">Orders</h3>
                                    <div id="admin-orders-list" class="space-y-1"></div>
                                </div>

                                <!-- Categories Section -->
                                <div id="admin-categories-section" class="hidden">
                                    <h3 class="px-3 py-2 text-xs font-bold uppercase tracking-wider text-slate-400">Categories</h3>
                                    <div id="admin-categories-list" class="space-y-1"></div>
                                </div>
                            </div>

                            <!-- No Results -->
                            <div id="admin-no-results" class="px-4 py-6 text-center text-sm text-slate-500 hidden">
                                <i class="fas fa-search text-2xl text-slate-300 mb-2"></i>
                                <p>No results found. Try a different search.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Section - Actions -->
                <div class="flex items-center justify-between gap-4 sm:justify-end sm:gap-6 lg:ml-6">
                    <!-- Notifications -->
                    <button class="group relative rounded-2xl border border-transparent bg-white/40 px-3 py-2 text-gray-600 transition hover:border-blue-100 hover:bg-white hover:text-secondary">
                        <i class="fas fa-bell text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>

                        <!-- Dropdown -->
                        <div class="invisible absolute right-0 top-14 w-80 rounded-2xl border border-slate-200 bg-white p-4 opacity-0 shadow-xl transition-all duration-200 group-hover:visible group-hover:opacity-100">
                            <div class="flex items-center space-x-2 border-b border-gray-200 pb-2">
                                <i class="fas fa-bell text-secondary"></i>
                                <h3 class="font-semibold">Notifications</h3>
                            </div>
                            <div class="space-y-2 max-h-64 overflow-y-auto">
                                <div class="cursor-pointer rounded-lg p-3 transition hover:bg-gray-50">
                                    <p class="text-sm font-medium">New order received</p>
                                    <p class="text-xs text-gray-500">5 minutes ago</p>
                                </div>
                                <div class="cursor-pointer rounded-lg p-3 transition hover:bg-gray-50">
                                    <p class="text-sm font-medium">User registration</p>
                                    <p class="text-xs text-gray-500">2 hours ago</p>
                                </div>
                            </div>
                        </div>
                    </button>

                    <!-- Profile Dropdown -->
                    <div class="relative group">
                        <button class="flex items-center space-x-2 rounded-2xl border border-transparent bg-white/40 px-2 py-1.5 text-gray-600 transition hover:border-blue-100 hover:bg-white hover:text-secondary">
                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-slate-800 flex items-center justify-center text-white shadow-md">
                                <i class="fas fa-user text-sm"></i>
                            </div>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div class="invisible absolute right-0 top-14 w-64 overflow-hidden rounded-2xl border border-slate-200 bg-white opacity-0 shadow-2xl transition-all duration-200 group-hover:visible group-hover:opacity-100">
                            <!-- User Info Header -->
                            <div class="bg-gradient-to-r from-secondary to-primary px-4 py-4 text-white">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 rounded-full bg-white/20 flex items-center justify-center text-lg">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div>
                                        <p class="font-semibold text-sm">{{ Auth::user()->name }}</p>
                                        <p class="text-xs text-white/80">{{ Auth::user()->email }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Menu Items -->
                            <div class="py-2">
                                <!-- Profile -->
                                <a href="{{ route('profile.edit') }}" class="flex items-center border-l-4 border-transparent px-4 py-3 text-sm text-gray-700 transition hover:border-secondary hover:bg-blue-50">
                                    <i class="fas fa-user-circle w-5 text-secondary mr-3"></i>
                                    <div>
                                        <p class="font-medium">View Profile</p>
                                        <p class="text-xs text-gray-500">Manage account info</p>
                                    </div>
                                </a>

                                <!-- Change Password -->
                                <a href="{{ route('profile.change-password') }}" class="flex items-center border-l-4 border-transparent px-4 py-3 text-sm text-gray-700 transition hover:border-green-500 hover:bg-green-50">
                                    <i class="fas fa-lock mr-3 w-5 text-green-600"></i>
                                    <div>
                                        <p class="font-medium">Change Password</p>
                                        <p class="text-xs text-gray-500">Update your password</p>
                                    </div>
                                </a>

                                <!-- Settings -->
                                <a href="{{ route('profile.edit') }}" class="flex items-center border-l-4 border-transparent px-4 py-3 text-sm text-gray-700 transition hover:border-purple-500 hover:bg-purple-50">
                                    <i class="fas fa-sliders-h mr-3 w-5 text-purple-600"></i>
                                    <div>
                                        <p class="font-medium">Account Settings</p>
                                        <p class="text-xs text-gray-500">Preferences & security</p>
                                    </div>
                                </a>

                                <!-- Divider -->
                                <hr class="my-2 border-gray-200">

                                <!-- Logout -->
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full flex items-center border-l-4 border-transparent px-4 py-3 text-sm text-red-600 transition hover:border-red-500 hover:bg-red-50">
                                        <i class="fas fa-sign-out-alt w-5 mr-3"></i>
                                        <div class="text-left">
                                            <p class="font-medium">Sign Out</p>
                                            <p class="text-xs text-red-500/70">End your session</p>
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <div class="min-h-screen bg-slate-100 p-4 sm:p-6 lg:p-8">
            @yield('content')
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebar = document.getElementById('adminSidebar');
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                sidebarBackdrop.classList.add('show');
                document.body.classList.add('overflow-hidden');
            }

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                sidebarBackdrop.classList.remove('show');
                document.body.classList.remove('overflow-hidden');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function() {
                    if (sidebar.classList.contains('-translate-x-full')) {
                        openSidebar();
                    } else {
                        closeSidebar();
                    }
                });
            }

            if (sidebarBackdrop) {
                sidebarBackdrop.addEventListener('click', closeSidebar);
            }

            window.addEventListener('resize', function() {
                if (window.innerWidth >= 1024) {
                    sidebarBackdrop.classList.remove('show');
                    document.body.classList.remove('overflow-hidden');
                } else {
                    sidebar.classList.add('-translate-x-full');
                }
            });
        });

        // Active nav item
        const currentPath = window.location.pathname;
        document.querySelectorAll('.nav-item').forEach(item => {
            item.classList.remove('active');
            if (item.getAttribute('href') === currentPath) {
                item.classList.add('active');
            }
        });

        // Admin Search Functionality
        const adminSearchInput = document.getElementById('admin-search');
        const adminSearchResults = document.getElementById('admin-search-results');
        const adminSearchLoading = document.getElementById('admin-search-loading');
        const adminSearchContent = document.getElementById('admin-search-content');
        const adminNoResults = document.getElementById('admin-no-results');

        const adminUsersSection = document.getElementById('admin-users-section');
        const adminProductsSection = document.getElementById('admin-products-section');
        const adminOrdersSection = document.getElementById('admin-orders-section');
        const adminCategoriesSection = document.getElementById('admin-categories-section');

        const adminUsersList = document.getElementById('admin-users-list');
        const adminProductsList = document.getElementById('admin-products-list');
        const adminOrdersList = document.getElementById('admin-orders-list');
        const adminCategoriesList = document.getElementById('admin-categories-list');

        let adminSearchTimeout = null;

        function hideAdminSearchResults() {
            adminSearchResults.classList.add('hidden');
        }

        function showAdminSearchResults() {
            adminSearchResults.classList.remove('hidden');
        }

        function clearAdminSearchResults() {
            adminUsersList.innerHTML = '';
            adminProductsList.innerHTML = '';
            adminOrdersList.innerHTML = '';
            adminCategoriesList.innerHTML = '';
            adminUsersSection.classList.add('hidden');
            adminProductsSection.classList.add('hidden');
            adminOrdersSection.classList.add('hidden');
            adminCategoriesSection.classList.add('hidden');
            adminNoResults.classList.add('hidden');
        }

        function renderAdminSearchResults(data) {
            clearAdminSearchResults();

            let hasResults = false;

            // Render Users
            if (data.users && data.users.length > 0) {
                hasResults = true;
                adminUsersSection.classList.remove('hidden');
                data.users.forEach(user => {
                    adminUsersList.innerHTML += `
                        <a href="${user.url}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-slate-700 transition hover:bg-blue-50 hover:text-blue-700">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-blue-400 to-blue-600 text-white">
                                <i class="fas fa-user text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate">${user.name}</p>
                                <p class="text-xs text-slate-400 truncate">${user.email}</p>
                            </div>
                        </a>
                    `;
                });
            }

            // Render Products
            if (data.products && data.products.length > 0) {
                hasResults = true;
                adminProductsSection.classList.remove('hidden');
                data.products.forEach(product => {
                    adminProductsList.innerHTML += `
                        <a href="${product.url}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-slate-700 transition hover:bg-green-50 hover:text-green-700">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-green-400 to-green-600 text-white">
                                <i class="fas fa-box text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate">${product.name}</p>
                                <p class="text-xs text-slate-400 truncate">${product.price}</p>
                            </div>
                        </a>
                    `;
                });
            }

            // Render Orders
            if (data.orders && data.orders.length > 0) {
                hasResults = true;
                adminOrdersSection.classList.remove('hidden');
                data.orders.forEach(order => {
                    adminOrdersList.innerHTML += `
                        <a href="${order.url}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-slate-700 transition hover:bg-purple-50 hover:text-purple-700">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-purple-400 to-purple-600 text-white">
                                <i class="fas fa-shopping-cart text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate">${order.invoice_number}</p>
                                <p class="text-xs text-slate-400 truncate">${order.total} • ${order.customer}</p>
                            </div>
                        </a>
                    `;
                });
            }

            // Render Categories
            if (data.categories && data.categories.length > 0) {
                hasResults = true;
                adminCategoriesSection.classList.remove('hidden');
                data.categories.forEach(category => {
                    adminCategoriesList.innerHTML += `
                        <a href="${category.url}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-slate-700 transition hover:bg-orange-50 hover:text-orange-700">
                            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-gradient-to-br from-orange-400 to-orange-600 text-white">
                                <i class="fas fa-tags text-xs"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="font-medium truncate">${category.name}</p>
                                <p class="text-xs text-slate-400 truncate">${category.slug}</p>
                            </div>
                        </a>
                    `;
                });
            }

            if (!hasResults) {
                adminNoResults.classList.remove('hidden');
            }

            showAdminSearchResults();
        }

        async function performAdminSearch(query) {
            if (query.length < 2) {
                hideAdminSearchResults();
                return;
            }

            adminSearchLoading.classList.remove('hidden');
            adminSearchContent.classList.add('hidden');
            adminNoResults.classList.add('hidden');
            showAdminSearchResults();

            try {
                const response = await fetch(`{{ route('admin.search') }}?q=${encodeURIComponent(query)}`);
                const data = await response.json();

                adminSearchLoading.classList.add('hidden');
                adminSearchContent.classList.remove('hidden');

                renderAdminSearchResults(data);
            } catch (error) {
                console.error('Search error:', error);
                adminSearchLoading.classList.add('hidden');
                adminSearchContent.classList.remove('hidden');
                adminNoResults.classList.remove('hidden');
            }
        }

        if (adminSearchInput) {
            adminSearchInput.addEventListener('input', function() {
                const query = this.value.trim();

                clearTimeout(adminSearchTimeout);

                if (query.length < 2) {
                    hideAdminSearchResults();
                    return;
                }

                adminSearchTimeout = setTimeout(() => {
                    performAdminSearch(query);
                }, 300);
            });

            adminSearchInput.addEventListener('focus', function() {
                if (this.value.trim().length >= 2) {
                    showAdminSearchResults();
                }
            });
        }

        // Close search results when clicking outside
        document.addEventListener('click', function(e) {
            if (!adminSearchInput?.contains(e.target) && !adminSearchResults?.contains(e.target)) {
                hideAdminSearchResults();
            }
        });

        // Keyboard navigation
        if (adminSearchInput) {
            adminSearchInput.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    hideAdminSearchResults();
                    this.blur();
                }
            });
        }

        document.querySelectorAll('[data-table-container]').forEach(container => {
            const table = container.querySelector('table');
            const tbody = table?.querySelector('tbody');
            const searchInput = container.querySelector('[data-table-search]');
            const meta = container.querySelector('[data-table-meta]');
            const emptyState = container.querySelector('[data-table-empty]');
            const loading = container.querySelector('[data-table-loading]');
            const sortButtons = container.querySelectorAll('[data-sort-index]');

            if (!table || !tbody) return;

            let rows = Array.from(tbody.querySelectorAll('tr')).filter(row => !row.hasAttribute('data-static-row'));

            const updateMeta = (visibleRows) => {
                if (!meta) return;
                meta.textContent = `${visibleRows.length} result${visibleRows.length === 1 ? '' : 's'}`;
            };

            const updateEmpty = (visibleRows) => {
                if (!emptyState) return;
                emptyState.classList.toggle('visible', visibleRows.length === 0);
            };

            const applyFilter = () => {
                const query = (searchInput?.value || '').trim().toLowerCase();
                const visibleRows = [];

                rows.forEach(row => {
                    const text = row.innerText.toLowerCase();
                    const show = !query || text.includes(query);
                    row.style.display = show ? '' : 'none';
                    if (show) visibleRows.push(row);
                });

                updateMeta(visibleRows);
                updateEmpty(visibleRows);
            };

            const sortRows = (index, direction, button) => {
                if (loading) loading.classList.add('visible');

                setTimeout(() => {
                    rows.sort((a, b) => {
                        const aCell = a.children[index]?.innerText.trim() || '';
                        const bCell = b.children[index]?.innerText.trim() || '';
                        const aNum = parseFloat(aCell.replace(/[^0-9.-]/g, ''));
                        const bNum = parseFloat(bCell.replace(/[^0-9.-]/g, ''));
                        const bothNumbers = !Number.isNaN(aNum) && !Number.isNaN(bNum);

                        let comparison = bothNumbers ?
                            aNum - bNum :
                            aCell.localeCompare(bCell, undefined, {
                                numeric: true,
                                sensitivity: 'base'
                            });

                        return direction === 'asc' ? comparison : -comparison;
                    });

                    rows.forEach(row => tbody.appendChild(row));
                    sortButtons.forEach(btn => btn.classList.remove('active-asc', 'active-desc'));
                    button.classList.add(direction === 'asc' ? 'active-asc' : 'active-desc');
                    applyFilter();

                    if (loading) loading.classList.remove('visible');
                }, 120);
            };

            if (searchInput) {
                searchInput.addEventListener('input', applyFilter);
            }

            sortButtons.forEach(button => {
                let direction = 'asc';
                button.addEventListener('click', () => {
                    const index = Number(button.getAttribute('data-sort-index'));
                    sortRows(index, direction, button);
                    direction = direction === 'asc' ? 'desc' : 'asc';
                });
            });

            applyFilter();
        });

        // Password visibility toggle
        document.querySelectorAll('.password-toggle').forEach(button => {
            button.addEventListener('click', function() {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                if (input) {
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    } else {
                        input.type = 'password';
                        this.innerHTML = '<i class="fas fa-eye"></i>';
                    }
                }
            });
        });
    </script>

    <script src="{{ asset('js/form-validation.js') }}"></script>
    @yield('scripts')
</body>

</html>