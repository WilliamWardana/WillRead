<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - WillRead</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Open Sans', sans-serif; }

        body { background-color: #E3D4B9; display: flex; min-height: 100vh; overflow-x: hidden; }

        .mesh-bg {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2;
            background: radial-gradient(at 0% 0%, #D9CBA0 0px, transparent 50%),
                        radial-gradient(at 100% 0%, #A67C4D 0px, transparent 50%),
                        radial-gradient(at 100% 100%, #4B3D2D 0px, transparent 50%),
                        radial-gradient(at 0% 100%, #8B5B29 0px, transparent 50%);
            opacity: 0.5; filter: blur(60px); animation: meshFlow 20s infinite alternate;
        }
        @keyframes meshFlow { from { transform: scale(1); } to { transform: scale(1.1) rotate(2deg); } }

        .sidebar {
            width: 280px; background: rgba(75, 61, 45, 0.95); backdrop-filter: blur(15px);
            height: 100vh; position: fixed; left: 0; top: 0; padding: 40px 20px;
            display: flex; flex-direction: column; color: #E3D4B9; z-index: 100;
            border-right: 1px solid rgba(227, 212, 185, 0.1);
        }

        .sidebar-brand { font-size: 26px; font-weight: 800; margin-bottom: 50px; text-align: center; letter-spacing: -1px; }
        .nav-menu { list-style: none; flex-grow: 1; }
        .nav-link {
            display: flex; align-items: center; padding: 15px 20px; color: rgba(227, 212, 185, 0.7);
            text-decoration: none; font-weight: 700; font-size: 14px; border-radius: 12px;
            transition: 0.3s; text-transform: uppercase; letter-spacing: 1px;
        }
        .nav-link:hover, .nav-link.active { background: rgba(227, 212, 185, 0.1); color: #E3D4B9; }

        .main-content {
            margin-left: 280px;
            width: calc(100% - 280px);
            padding: 50px;
            min-height: 100vh;
            position: relative;
        }

        .logout-section { margin-top: auto; padding-top: 20px; border-top: 1px solid rgba(227, 212, 185, 0.1); }
    </style>
    @stack('css')
</head>
<body>
    <div class="mesh-bg"></div>
    @if(auth()->user()->role !== 'staff')
        <aside class="sidebar">
            <div class="sidebar-brand">WillRead Admin</div>
            <ul class="nav-menu">
                <li class="nav-item">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.borrowings') }}" class="nav-link {{ Request::is('admin/borrowings') ? 'active' : '' }}">Borrowing History</a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.users') }}" class="nav-link {{ Request::is('admin/users*') ? 'active' : '' }}">User Management</a>
                </li>
            </ul>
            <div class="logout-section">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="nav-link" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">Logout</button>
                </form>
            </div>
        </aside>
    @endif

    <main class="main-content" style="{{ auth()->user()->role === 'staff' ? 'margin-left: 0; width: 100%;' : '' }}">
        @yield('admin-content')
    </main>
    @stack('js')
</body>
</html>
