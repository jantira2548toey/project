<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('page-title', 'Income & Expense Tracker')</title>
    <meta name="description" content="Track your income and expenses easily with our Income & Expense Tracker.">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            /* Palette Variables */
            --primary-color: #ff8fab; /* Pink Pop */
            --secondary-color: #ffc2d1; /* Soft Pink */
            --bg-color: #fff9fa; /* Very Light Pink Background */
            --text-dark: #4a4a4a;
            --success-color: #70e000; /* Fresh Green */
            --danger-color: #ff5d8f; /* Hot Pink/Red */
            --card-shadow: 0 10px 30px rgba(255, 143, 171, 0.15);
        }

        /* Global Styles */
        body {
            background-color: var(--bg-color);
            background-image: radial-gradient(circle at 10% 20%, rgba(255, 226, 226, 0.4) 0%, transparent 20%),
                              radial-gradient(circle at 90% 80%, rgba(255, 200, 221, 0.4) 0%, transparent 20%);
            font-family: 'Prompt', 'Nunito', sans-serif; /* Priority to Thai font */
            color: var(--text-dark);
            min-height: 100vh;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand {
            font-family: 'Nunito', 'Prompt', sans-serif; /* Headings prioritize Nunito for roundness */
        }

        /* Navbar Styles (Glassmorphism) */
        .navbar {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-bottom: 2px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary-color) !important;
            font-size: 1.5rem;
            letter-spacing: -0.5px;
        }

        .navbar-nav .nav-link {
            color: #666 !important;
            font-weight: 600;
            margin: 0 8px;
            border-radius: 20px;
            padding: 8px 16px !important;
            transition: all 0.3s ease;
        }

        .navbar-nav .nav-link:hover, .navbar-nav .nav-link.active {
            color: var(--primary-color) !important;
            background-color: #fff0f3;
        }

        /* Main Container */
        .container {
            padding-top: 40px;
            padding-bottom: 60px;
            max-width: 1100px;
        }

        /* Page Title */
        .page-title {
            font-size: 2.2rem;
            color: var(--primary-color);
            text-align: center;
            font-weight: 800;
            margin-bottom: 40px;
            position: relative;
            display: inline-block;
            left: 50%;
            transform: translateX(-50%);
        }
        
        /* Underline decoration for title */
        .page-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--primary-color);
            margin: 10px auto 0;
            border-radius: 2px;
        }

        /* --- Cards --- */
        .card {
            background-color: #fff;
            border-radius: 24px;
            border: none;
            box-shadow: var(--card-shadow);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(255, 143, 171, 0.25);
        }

        .card-body {
            padding: 2rem;
        }

        .card-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        /* --- Custom Buttons --- */
        /* Base Button Style */
        .btn-custom {
            border: none;
            padding: 10px 24px;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            color: white;
            letter-spacing: 0.5px;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0,0,0,0.15);
            color: white;
        }

        /* Income/Save (Green Gradient) */
        .btn-save, .btn-income {
            background: linear-gradient(45deg, #70e000, #38b000);
        }
        .btn-save:hover, .btn-income:hover {
            background: linear-gradient(45deg, #38b000, #008000);
        }

        /* Expense/Cancel (Red/Pink Gradient) */
        .btn-cancel, .btn-expense {
            background: linear-gradient(45deg, #ff5d8f, #e01e37);
        }
        .btn-cancel:hover, .btn-expense:hover {
            background: linear-gradient(45deg, #e01e37, #c71f37);
        }

        /* General Info/Edit (Blue Gradient) */
        .btn-info, .btn-edit {
            background: linear-gradient(45deg, #4cc9f0, #4361ee);
            color: white !important;
        }
        
        /* Warning (Orange) */
        .btn-warning {
            background: linear-gradient(45deg, #faa307, #f48c06);
            color: white !important;
        }

        /* Summary Cards (Dashboard) */
        .summary-card {
            background: white;
            border-radius: 24px;
            box-shadow: var(--card-shadow);
            padding: 25px;
            text-align: center;
            height: 100%;
            border: 1px solid #fff0f3;
            position: relative;
            overflow: hidden;
        }
        
        /* Decorative circle in background */
        .summary-card::before {
            content: '';
            position: absolute;
            top: -20px;
            right: -20px;
            width: 100px;
            height: 100px;
            background: rgba(255, 194, 209, 0.2);
            border-radius: 50%;
        }

        .summary-card h5 {
            color: #888;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }

        .summary-card h3 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0;
        }

        .text-income { color: #38b000; }
        .text-expense { color: #e01e37; }
        .text-balance { color: #4361ee; }


        /* --- Table Styles --- */
        .table-container {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
        }

        .table {
            margin-bottom: 0;
            background-color: white;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #ffe5ec;
            color: #d63384;
            font-weight: 700;
            border: none;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table-hover tbody tr:hover {
            background-color: #fff9fa;
        }

        /* --- Forms --- */
        .form-label {
            font-weight: 600;
            color: #666;
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            border-radius: 12px;
            border: 1px solid #e0e0e0;
            padding: 12px 15px;
            background-color: #fdfdfd;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 4px rgba(255, 194, 209, 0.3);
            background-color: white;
        }

        /* Alerts */
        .alert {
            border-radius: 15px;
            border: none;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }
        
        /* Mobile Adjustments */
        @media (max-width: 768px) {
            .page-title { font-size: 1.8rem; }
            .card-body { padding: 1.5rem; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-lg-5">
            <a class="navbar-brand" href="{{ route('index') }}">
                <i class="bi bi-flower1"></i> Money Blossom
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('index') ? 'active' : '' }}" href="{{ route('index') }}">
                            <i class="bi bi-house-door-fill me-1"></i> หน้าหลัก
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('add_income') ? 'active' : '' }}" href="{{ route('add_income') }}">
                            <i class="bi bi-plus-circle-fill text-success me-1"></i> รับ
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('add_expense') ? 'active' : '' }}" href="{{ route('add_expense') }}">
                            <i class="bi bi-dash-circle-fill text-danger me-1"></i> จ่าย
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('categories.index') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                            <i class="bi bi-tags-fill text-warning me-1"></i> หมวดหมู่
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="bi bi-check-circle-fill fs-4 me-2"></i>
                <div>
                    <strong>สำเร็จ!</strong> {{ session('success') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center" role="alert">
                <i class="bi bi-exclamation-triangle-fill fs-4 me-2"></i>
                <div>
                    <strong>ข้อผิดพลาด!</strong> {{ session('error') }}
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        
        <h1 class="page-title">@yield('page-title', 'Money Blossom Tracker')</h1>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Optional: Auto-hide alert after 5 seconds
        setTimeout(function() {
            let alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                let bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);
    </script>
</body>
</html>