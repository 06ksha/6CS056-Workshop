<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Training Institute Management System')</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5e7eb;
            padding: 14px 24px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 24px;
        }
        .nav-link {
            text-decoration: none;
            color: #374151;
            font-weight: 500;
            font-size: 15px;
        }
        .nav-link:hover, .nav-link.active {
            color: #2563eb;
        }
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            border: none;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
        }
        .btn-primary {
            background: #2563eb;
            color: #ffffff;
        }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-secondary {
            background: #e5e7eb;
            color: #1f2937;
        }
        .btn-danger {
            background: #dc2626;
            color: #ffffff;
            padding: 4px 10px;
            font-size: 13px;
        }
        .btn-sm {
            padding: 6px 12px;
            font-size: 13px;
        }
        .container {
            width: 100%;
            max-width: 960px;
            margin: 32px auto;
            padding: 0 20px;
            flex: 1;
        }
        .page-title {
            font-size: 28px;
            font-weight: 700;
            margin: 0 0 18px;
            color: #111827;
        }
        .alert-success {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
        }
        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fecaca;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
        }
        .search-box {
            margin: 16px 0 20px;
            max-width: 340px;
        }
        .search-box label {
            display: block;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
            background: #ffffff;
        }
        .form-control:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .table-card, .card {
            background: #ffffff;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.06);
            overflow: hidden;
        }
        .card { padding: 24px; }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            padding: 13px 16px;
            text-align: left;
            border-bottom: 1px solid #f1f5f9;
            font-size: 14px;
        }
        th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
        }
        .action-links {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .action-links a {
            color: #2563eb;
            text-decoration: none;
            font-size: 13px;
        }
        .action-links a:hover { text-decoration: underline; }
        .pagination {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 18px;
        }
        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 500;
            font-size: 14px;
        }
        .detail-row {
            padding: 10px 0;
            border-bottom: 1px solid #f1f5f9;
            font-size: 15px;
        }
        .footer {
            text-align: center;
            padding: 18px;
            font-size: 13px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    @auth
        <nav class="navbar">
            <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}">Students</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">Log Out</button>
            </form>
        </nav>
    @endauth

    <main class="container">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <ul style="margin:0; padding-left:18px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="footer">
        &copy; {{ date('Y') }} Training Institute Management System
    </footer>
</body>
</html>