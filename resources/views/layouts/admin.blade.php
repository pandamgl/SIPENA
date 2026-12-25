<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIPENA Admin')</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        .logout-btn {
            background: none;
            border: none;
            color: #e51b24;
            cursor: pointer;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 15px;
            width: 100%;
            text-align: left;
            transition: background 0.2s;
        }

        .logout-btn:hover {
            background-color: #ffe6e6;
            border-radius: 6px;
        }

        .profile-circle {
            background-color: #ffffff !important;
            border: 1px solid #ececec;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            padding: 14px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .profile-circle img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .profile-name {
            font-weight: 700 !important;
            letter-spacing: 1px;
        }

        /* Notifikasi Dropdown Overlay */
        .notif-wrapper {
            position: relative;
            display: inline-block;
        }

        .bell-icon {
            font-size: 22px;
            color: #333;
            cursor: pointer;
            position: relative;
        }

        .notif-badge {
            position: absolute;
            top: -5px;
            right: -7px;
            background-color: #e51b24;
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 5px;
            border-radius: 50%;
            min-width: 17px;
            height: 17px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .notif-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 35px;
            width: 320px;
            background-color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            border: 1px solid #eeeeee;
            z-index: 1000;
            overflow: hidden;
        }

        .notif-dropdown.show {
            display: block;
        }

        .notif-header {
            padding: 12px 16px;
            background-color: #fafafa;
            border-bottom: 1px solid #eeeeee;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            color: #1a1a1a;
        }

        .notif-body {
            max-height: 300px;
            overflow-y: auto;
        }

        .notif-item {
            display: block;
            padding: 12px 16px;
            border-bottom: 1px solid #f5f5f5;
            text-decoration: none;
            color: #333;
            transition: background 0.2s;
        }

        .notif-item:hover {
            background-color: #f9f9f9;
        }

        .notif-item-title {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #1a1a1a;
        }

        .notif-item-meta {
            font-size: 11px;
            color: #777;
            display: flex;
            justify-content: space-between;
        }

        .notif-empty {
            padding: 24px 16px;
            text-align: center;
            font-size: 13px;
            color: #888;
        }

        .notif-footer {
            padding: 10px 16px;
            text-align: center;
            background-color: #fafafa;
            border-top: 1px solid #eeeeee;
        }

        .notif-footer a {
            font-size: 12px;
            color: #e51b24;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="profile-section">
            <div class="profile-circle">
                <img src="{{ asset('images/logo-narasi.png') }}" alt="Logo NARASI">
            </div>
            <div class="profile-name">NARASI</div>
        </div>

        <ul class="menu-list">
            <li>
                <a href="{{ route('admin.dashboard') }}"
                    class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i> Beranda
                </a>
            </li>
            <li>
                <a href="{{ route('admin.pengajuan.index') }}"
                    class="menu-item {{ request()->routeIs('admin.pengajuan.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-file-arrow-up"></i> Kelola Pengajuan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.rekapitulasi') }}"
                    class="menu-item {{ request()->routeIs('admin.rekapitulasi') ? 'active' : '' }}">
                    <i class="fa-solid fa-chart-pie"></i> Rekapitulasi
                </a>
            </li>
            @if(Auth::check() && Auth::user()->role === 'super_admin')
            <li>
                <a href="{{ route('admin.users.index') }}"
                    class="menu-item {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.kategori.*') || request()->routeIs('admin.prodi.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-users-gear"></i> Manajemen
                </a>
            </li>
            @endif
        </ul>
    </aside>

    <!-- KANVAS UTAMA -->
    <main class="main-content">
        <!-- Topbar Kanan Atas -->
        <div class="topbar">
            @php
                $adminNotifList = \App\Models\PengajuanBerita::with('user.prodiUnit')
                    ->where('status', 'In Review')
                    ->latest()
                    ->take(10)
                    ->get();
            @endphp
            <div class="notif-wrapper">
                <i class="fa-regular fa-bell bell-icon" id="adminBellIcon" title="Notifikasi Pengajuan Masuk">
                    @if($adminNotifList->count() > 0)
                        <span class="notif-badge" id="adminNotifBadge">{{ $adminNotifList->count() }}</span>
                    @endif
                </i>
                <div class="notif-dropdown" id="adminNotifDropdown">
                    <div class="notif-header">
                        <span>Pengajuan Masuk</span>
                        <button type="button" id="adminMarkAllRead" style="background: none; border: none; color: #e51b24; font-size: 11px; font-weight: 600; cursor: pointer;">Tandai dibaca</button>
                    </div>
                    <div class="notif-body">
                        @forelse($adminNotifList as $notif)
                            <a href="{{ route('admin.pengajuan.show', $notif->id) }}" class="notif-item admin-notif-item" data-id="{{ $notif->id }}">
                                <div class="notif-item-title">{{ \Illuminate\Support\Str::limit($notif->judul_berita, 45) }}</div>
                                <div class="notif-item-meta">
                                    <span>{{ $notif->user->prodiUnit->nama_prodi_unit ?? ($notif->user->nama_lengkap ?? 'User') }}</span>
                                    <span>{{ $notif->created_at ? $notif->created_at->diffForHumans() : '' }}</span>
                                </div>
                            </a>
                        @empty
                            <div class="notif-empty">Tidak ada pengajuan baru yang menunggu review.</div>
                        @endforelse
                    </div>
                    <div class="notif-footer">
                        <a href="{{ route('admin.pengajuan.index') }}">Kelola Semua Pengajuan &rarr;</a>
                    </div>
                </div>
            </div>

            <div class="user-dropdown" style="position: relative;">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-btn" title="Keluar dari sistem">
                        <i class="fa-solid fa-right-from-bracket"></i> Logout
                    </button>
                </form>
            </div>
        </div>

        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const bellIcon = document.getElementById('adminBellIcon');
            const dropdown = document.getElementById('adminNotifDropdown');
            const badge = document.getElementById('adminNotifBadge');
            const markAllReadBtn = document.getElementById('adminMarkAllRead');
            const notifItems = document.querySelectorAll('.admin-notif-item');

            function syncAdminNotifBadge() {
                const readIds = JSON.parse(localStorage.getItem('sipena_admin_read_notifs') || '[]');
                let unreadCount = 0;
                notifItems.forEach(item => {
                    const id = String(item.getAttribute('data-id'));
                    if (readIds.includes(id)) {
                        item.style.opacity = '0.6';
                    } else {
                        item.style.opacity = '1';
                        unreadCount++;
                    }
                });
                if (badge) {
                    if (unreadCount > 0) {
                        badge.textContent = unreadCount;
                        badge.style.display = 'flex';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            }

            syncAdminNotifBadge();

            if (markAllReadBtn) {
                markAllReadBtn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    const allIds = Array.from(notifItems).map(item => String(item.getAttribute('data-id')));
                    localStorage.setItem('sipena_admin_read_notifs', JSON.stringify(allIds));
                    syncAdminNotifBadge();
                });
            }

            if (bellIcon && dropdown) {
                bellIcon.addEventListener('click', function (e) {
                    e.stopPropagation();
                    dropdown.classList.toggle('show');
                });
                document.addEventListener('click', function (e) {
                    if (!dropdown.contains(e.target) && e.target !== bellIcon) {
                        dropdown.classList.remove('show');
                    }
                });
            }
        });
    </script>
    @stack('scripts')
</body>

</html>