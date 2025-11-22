<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar with Notification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding-top: 60px;
            font-family: 'Montserrat', serif;
            /* background-color: #EFE9E9 !important; */
        }

        .navbar {
            /* background-color: white !important; */
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 10px 20px;
            position: fixed;
            top: 0;
            z-index: 1100;
            height: 60px;
            width: calc(100% - 250px);
            /* Adjust for full sidebar */
            left: 250px;
            /* Start after sidebar */
            overflow-x: hidden;
            /* Prevent horizontal overflow */
            transition: width 0.3s ease-in-out, left 0.3s ease-in-out;
        }

        .navbar.sidebar-minimized {
            width: calc(100% - 60px);
            /* Adjust for minimized sidebar */
            left: 60px;
        }

        .navbar.sidebar-hidden {
            width: 100%;
            /* Full width when sidebar is hidden */
            left: 0;
        }

        .navbar-toggle {
            background: none;
            border: none;
            color: black !important;
            font-size: 24px;
            cursor: pointer;
            padding: 0;
        }

        .notification-icon {
            font-size: 24px;
            cursor: pointer;
            position: relative;
            margin-left: 15px;
            z-index: 1101;
            /* Ensure visibility */
        }

        .notification-icon i {
            color: black !important;
            transition: color 0.3s ease;
        }

        .notification-icon i:hover {
            color: #0A6DFF;
        }

        .notification-container {
            display: none;
            position: fixed;
            top: 60px;
            right: 20px;
            /* Fixed position for consistency */
            background: #fff;
            width: 320px;
            border-radius: 10px;
            padding: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            z-index: 1001;
            height: auto;
            /* Fit content to avoid scrollbar */
            overflow-y: hidden;
            /* Prevent vertical scrollbar */
        }

        .notification-container::before {
            content: "";
            position: absolute;
            top: -5px;
            right: 20px;
            width: 10px;
            height: 10px;
            background: #fff;
            transform: rotate(45deg);
            box-shadow: -2px -2px 5px rgba(0, 0, 0, 0.1);
        }

        .notification-list {
            max-height: none;
            /* Remove height restriction */
            overflow-y: hidden;
            /* Ensure no scrollbar */
        }

        .notification-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
            border-bottom: 1px solid #ddd;
        }

        .notification-item strong {
            font-size: 16px;
        }

        .notification-item p {
            font-size: 14px;
            color: gray;
            margin: 0;
        }

        .notification-item .time {
            font-size: 12px;
            color: gray;
        }

        @media (max-width: 768px) {
            .navbar {
                width: 100%;
                left: 0;
            }

            .navbar.sidebar-minimized,
            .navbar.sidebar-hidden {
                width: 100%;
                left: 0;
            }

            .notification-container {
                right: 10px;
                width: 90%;
                max-width: 320px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .navbar {
                width: calc(100% - 200px);
                /* Adjust for tablet sidebar */
                left: 200px;
            }

            .navbar.sidebar-minimized {
                width: calc(100% - 60px);
                left: 60px;
            }
        }

        .profile-icon img {
            border: 2px solid #fff;
            background-color: #000;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .profile-icon img:hover {
            transform: scale(1.1);
        }

        #navBellCount {
            position: absolute;
            top: -6px;
            right: -6px;
            font-size: 0.65rem;
            padding: 0.18rem 0.38rem;
            border-radius: 999px;
            background: #dc3545;
            /* red background */
            color: #fff;
            display: none;
            /* hidden by default */
            line-height: 1;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.15);
        }
    </style>
</head>

<body>
    <!-- Navbar Component -->
    <nav class="navbar" id="navbar">
        <div class="container-fluid d-flex  align-items-start">
            <div class="d-flex align-items-start">
                <button class="navbar-toggle me-2" id="sidebarToggle">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            <div class="d-flex align-items-center position-relative">
                <!-- <div class="notification-icon" id="notificationIcon">
                    <i class="bi bi-bell-fill"></i>
                </div> -->
                <div class="notification-icon" id="notificationIcon">
                    <i class="bi bi-bell-fill" aria-hidden="true"></i>
                    <span id="navBellCount" aria-hidden="true">0</span> <!-- ✅ Red badge -->
                    <span id="srNotifAnnounce" class="sr-only" aria-live="polite"></span>
                </div>

                <div class="profile-icon ms-3">
                    <a href="<?php echo base_url('admin/profile'); ?>">
                        <img src="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.png'); ?>"
                            class="rounded-circle"
                            alt="Profile"
                            width="32"
                            height="32">
                    </a>
                </div>


            </div>
        </div>
    </nav>

    <!-- Notification Dropdown -->
    <div class="notification-container" id="notificationDropdown">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Notifications</h5>
            <button class="btn-close" id="closeNotification"></button>
        </div>
        <hr>
        <div class="notification-list" id="notificationList">
            <div class="notification-item text-muted" id="notifEmpty">No notifications</div>
        </div>
    </div>



    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Notification dropdown functionality
            const notificationIcon = document.getElementById('notificationIcon');
            const notificationDropdown = document.getElementById('notificationDropdown');
            const closeNotification = document.getElementById('closeNotification');
            const notificationList = document.getElementById('notificationList');
            const notifEmpty = document.getElementById('notifEmpty');

            // API endpoints (adjust if needed)
            // const API_LIST = '<?= base_url("notifications/list_unread") ?>';
            // // Updated endpoints to point to your new controller:
            const API_UNREAD_COUNT = '<?= base_url("NovaBeaconController/unread_count") ?>';
            const API_LIST = '<?= base_url("NovaBeaconController/list_unread") ?>';
            const API_MARK_READ = '<?= base_url("NovaBeaconController/mark_read") ?>';

            function escapeHtml(s) {
                return (s || '').replace(/[&<>"'`]/g, (m) => ({
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#39;',
                    '`': '&#96;'
                } [m]));
            }

            function timeAgo(date) {
                const now = new Date();
                const then = new Date(date.replace(' ', 'T'));
                const diff = Math.floor((now - then) / 1000);
                if (diff < 60) return diff + 's ago';
                if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
                if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
                return then.toLocaleDateString();
            }

            function renderNotifications(list) {
                notificationList.innerHTML = '';
                if (!list || list.length === 0) {
                    notifEmpty.style.display = '';
                    notificationList.appendChild(notifEmpty);
                    return;
                }
                notifEmpty.style.display = 'none';
                list.forEach(item => {
                    const div = document.createElement('div');
                    div.className = 'notification-item';
                    div.innerHTML = `<div><strong>${escapeHtml(item.title||'')}</strong><p>${escapeHtml(item.message||'')}</p></div><span class="time">${timeAgo(item.created_at)}</span>`;
                    notificationList.appendChild(div);
                });
            }

            function fetchNotifications() {
                fetch(API_LIST)
                    .then(res => res.json())
                    .then(list => renderNotifications(list))
                    .then(() => {
                        // Fetch unread count too
                        fetch(API_UNREAD_COUNT)
                            .then(res => res.json())
                            .then(data => showBadge(Number(data.count || 0)))
                            .catch(() => showBadge(0));
                    })

                    .catch(() => renderNotifications([]));
            }

            if (notificationIcon && notificationDropdown && closeNotification) {
                notificationIcon.addEventListener('click', (event) => {
                    event.stopPropagation();
                    notificationDropdown.style.display = notificationDropdown.style.display === 'block' ? 'none' : 'block';
                    if (notificationDropdown.style.display === 'block') fetchNotifications();
                });

                closeNotification.addEventListener('click', () => {
                    notificationDropdown.style.display = 'none';
                });

                window.addEventListener('click', (event) => {
                    if (!notificationIcon.contains(event.target) && !notificationDropdown.contains(event.target)) {
                        notificationDropdown.style.display = 'none';
                    }
                });
            }

            // Sidebar toggle functionality (unchanged)
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const navbar = document.querySelector('.navbar');
            const contentWrapper = document.getElementById('contentWrapper');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', () => {
                    if (window.innerWidth <= 768) {
                        // Mobile behavior
                        if (sidebar) {
                            sidebar.classList.toggle('active');
                            navbar.classList.toggle('sidebar-hidden', !sidebar.classList.contains('active'));
                        }
                    } else {
                        // Desktop behavior - minimize/maximize
                        if (sidebar && contentWrapper) {
                            const isMinimized = sidebar.classList.toggle('minimized');
                            navbar.classList.toggle('sidebar-minimized', isMinimized);
                            contentWrapper.classList.toggle('minimized', isMinimized);
                        }
                    }
                });
            }
        });
    </script>
    <script>
        function showBadge(count) {
            const navBellCount = document.getElementById('navBellCount');
            if (!navBellCount) return;

            if (count > 0) {
                navBellCount.style.display = 'inline-block';
                navBellCount.textContent = count;
            } else {
                navBellCount.style.display = 'none';
                navBellCount.textContent = '0';
            }
        }
    </script>

</body>

</html>