<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Reservasi Laboratorium') - Politeknik Caltex Riau</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }


        body {
            background-color: #f4f7fb;
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }


        /* Sidebar Kiri */
        .sidebar {
            width: 240px;
            background-color: #0b2545;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 100;
            transition: transform 0.25s ease;
        }


        .sidebar.collapsed {
            transform: translateX(-240px);
        }


        .brand-logo {
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 20px;
            font-size: 16px;
            font-weight: 700;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            letter-spacing: 0.2px;
        }


        .brand-logo span {
            color: #38bdf8;
            margin: 0 4px;
        }


        .nav-menu {
            padding: 18px 12px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }


        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.2s;
        }


        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }


        .nav-link.active {
            background-color: #1d4ed8;
            color: #ffffff;
            font-weight: 600;
        }


        .sidebar-footer {
            padding: 16px 12px;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }


        .logout-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            color: #f87171;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-radius: 8px;
            transition: background 0.2s;
        }


        .logout-link:hover {
            background-color: rgba(248, 113, 113, 0.12);
        }


        /* Kontainer Utama Kanan */
        .main-wrapper {
            flex: 1;
            margin-left: 240px;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            transition: margin-left 0.25s ease;
        }


        .main-wrapper.expanded {
            margin-left: 0;
        }


        /* Topbar Atas */
        .topbar {
            height: 64px;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 90;
        }


        .toggle-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #475569;
            display: flex;
            align-items: center;
            padding: 6px;
            border-radius: 6px;
        }


        .toggle-btn:hover {
            background-color: #f1f5f9;
        }


        .topbar-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }


        .notif-btn {
            position: relative;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
        }


        .notif-dot {
            position: absolute;
            top: -1px;
            right: -1px;
            width: 7px;
            height: 7px;
            background-color: #ef4444;
            border-radius: 50%;
        }


        .user-profile {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            position: relative;
        }


        .avatar-circle {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background-color: #1d4ed8;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
        }


        /* Area Konten */
        .content-area {
            padding: 28px;
            flex: 1;
        }


        /* Alert Sukses */
        .alert-success {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            color: #065f46;
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }


        /* Responsif Mobile */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-240px);
            }
            .sidebar.open {
                transform: translateX(0);
            }
            .main-wrapper {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>


    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div>
            <div class="brand-logo">
                Politeknik <span>Caltex</span> Riau
            </div>


            <nav class="nav-menu">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"></path>
                        <polyline points="9 22 9 12 15 12 15 22"></polyline>
                    </svg>
                    <span>Dashboard</span>
                </a>


                <a href="{{ route('laboratorium') }}" class="nav-link {{ request()->routeIs('laboratorium*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path>
                        <circle cx="9" cy="7" r="4"></circle>
                        <path d="M23 21v-2a4 4 0 0 0-3-3.87"></path>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
                    </svg>
                    <span>Laboratorium</span>
                </a>


                <a href="{{ route('reservasi') }}" class="nav-link {{ request()->routeIs('reservasi*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                        <rect x="9" y="9" width="6" height="6"></rect>
                    </svg>
                    <span>Reservasi</span>
                </a>


                <a href="{{ route('riwayat') }}" class="nav-link {{ request()->routeIs('riwayat*') ? 'active' : '' }}">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="8" y1="6" x2="21" y2="6"></line>
                        <line x1="8" y1="12" x2="21" y2="12"></line>
                        <line x1="8" y1="18" x2="21" y2="18"></line>
                        <line x1="3" y1="6" x2="3.01" y2="6"></line>
                        <line x1="3" y1="12" x2="3.01" y2="12"></line>
                        <line x1="3" y1="18" x2="3.01" y2="18"></line>
                    </svg>
                    <span>Riwayat Reservasi</span>
                </a>
            </nav>
        </div>


        <div class="sidebar-footer">
            <a href="{{ route('logout') }}" class="logout-link">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
                <span>Keluar</span>
            </a>
        </div>
    </aside>


    <!-- Konten Kanan -->
    <div class="main-wrapper" id="mainWrapper">
        <header class="topbar">
            <button class="toggle-btn" onclick="toggleSidebar()" title="Buka/Tutup Menu">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>


            <div class="topbar-right">
                <button class="notif-btn" title="Notifikasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"></path>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"></path>
                    </svg>
                    <span class="notif-dot"></span>
                </button>


                <div class="user-profile" title="{{ session('user_role', 'Mahasiswa') }}">
                    <div class="avatar-circle">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </div>
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2">
                        <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                </div>
            </div>
        </header>


        <main class="content-area">
            @if(session('success'))
                <div class="alert-success">
                    {{ session('success') }}
                </div>
            @endif


            @yield('content')
        </main>
    </div>


    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const mainWrapper = document.getElementById('mainWrapper');


            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('open');
            } else {
                sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('expanded');
            }
        }
    </script>
</body>
</html>