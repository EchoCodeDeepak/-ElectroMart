<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Seller Dashboard') - Electro-Mart</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <style>
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .sidebar {
            background-color: #2c3e50;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
            position: fixed;
            width: 250px;
            left: 0;
            top: 0;
            overflow-y: auto;
            /* Hide scrollbar while keeping scroll functionality */
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;      /* Firefox */
        }
        
        /* Chrome, Safari, and Opera */
        .sidebar::-webkit-scrollbar {
            width: 0;
            height: 0;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: transparent;
        }
        
        .sidebar a {
            color: #ecf0f1;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        
        .sidebar a:hover,
        .sidebar a.active {
            background-color: #34495e;
            border-left-color: #3498db;
            color: white;
        }
        
        .sidebar .nav-title {
            padding: 15px 20px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
            color: #95a5a6;
            margin-top: 20px;
        }
        
        .main-content {
            margin-left: 250px;
            padding: 20px;
        }
        
        .topbar {
            background-color: white;
            padding: 15px 20px;
            border-bottom: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 20px;
        }
        
        .stat-card.blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .stat-card.green { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .stat-card.orange { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .stat-card.purple { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        
        .stat-card h3 {
            font-size: 32px;
            font-weight: bold;
            margin: 10px 0;
        }
        
        .stat-card p {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
        }
        
        .alert {
            border: none;
            border-radius: 5px;
        }
        
        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }
        
        table {
            background-color: white;
        }
        
        .badge {
            padding: 6px 12px;
            font-size: 12px;
            border-radius: 20px;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }
            
            .main-content {
                margin-left: 200px;
                padding: 10px;
            }
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <!-- Sidebar Navigation -->
    <div class="sidebar">
        <div class="text-center mb-4">
            <h5 class="mb-1"><i class="fas fa-store"></i> Seller Hub</h5>
            <small class="text-muted">{{ auth()->user()->seller->shop_name ?? 'My Store' }}</small>
        </div>
        
        <nav>
            <div class="nav-title">Menu</div>
            
            <a href="{{ route('seller.dashboard') }}" class="@if(request()->routeIs('seller.dashboard')) active @endif">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            
            <a href="{{ route('seller.products.index') }}" class="@if(request()->routeIs('seller.products.*')) active @endif">
                <i class="fas fa-box"></i> Products
            </a>
            
            <a href="{{ route('seller.orders.index') }}" class="@if(request()->routeIs('seller.orders.*')) active @endif">
                <i class="fas fa-shopping-cart"></i> Orders
            </a>
            
            <a href="{{ route('seller.earnings.index') }}" class="@if(request()->routeIs('seller.earnings.*')) active @endif">
                <i class="fas fa-chart-bar"></i> Earnings
            </a>
            
            <a href="{{ route('seller.withdrawals.index') }}" class="@if(request()->routeIs('seller.withdrawals.*')) active @endif">
                <i class="fas fa-wallet"></i> Withdrawals
            </a>
            
            <div class="nav-title">Account</div>
            
            <a href="{{ route('seller.profile.show') }}" class="@if(request()->routeIs('seller.profile.*')) active @endif">
                <i class="fas fa-user"></i> Profile
            </a>
            
            <a href="{{ route('seller.profile.documents') }}" class="@if(request()->routeIs('seller.profile.documents')) active @endif">
                <i class="fas fa-file-upload"></i> Documents
            </a>
            
            <a href="{{ route('seller.profile.bank-details') }}" class="@if(request()->routeIs('seller.profile.bank-details')) active @endif">
                <i class="fas fa-university"></i> Bank Details
            </a>
            
            <div class="nav-title">Admin</div>
            
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('admin.products.pending') }}">
                    <i class="fas fa-check-circle"></i> Product Approvals
                </a>
                
                <a href="{{ route('admin.sellers.index') }}">
                    <i class="fas fa-users"></i> Sellers
                </a>
                
                <a href="{{ route('admin.withdrawals.index') }}">
                    <i class="fas fa-coins"></i> Withdrawals
                </a>
            @endif
            
            <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>
    
    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
        @csrf
    </form>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <div class="topbar">
            <div>
                <h4 class="mb-0">@yield('page-title', 'Dashboard')</h4>
            </div>
            <div class="text-end">
                <span class="me-3">{{ auth()->user()->name }}</span>
                <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}&background=random" alt="Avatar" class="rounded-circle" width="35" height="35">
            </div>
        </div>
        
        <!-- Alerts -->
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show">
                <i class="fas fa-exclamation-triangle"></i> {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        
        <!-- Page Content -->
        @yield('content')
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Password toggle -->
    <script>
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
