<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permission Management</title>
    <link rel="icon" type="image/jpg" sizes="32x32" href="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>">
    
    <!-- Same as Dashboard -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --accent-1: #ff4040;
            --accent-2: #470000;
            --card-bg: #ffffff;
            --muted-bg: #f4f6f8;
            --text-dark: #1a1a1a;
            --border: #e9ecef;
        }

        html, body {
            height: 100%;
        }

        body {
            background-color: var(--muted-bg) !important;
            color: var(--text-dark);
            font-family: 'Montserrat', serif;
            overflow-x: hidden;
        }

        /* SAME AS DASHBOARD */
        .dashboard-wrapper {
            margin-left: 250px;
            padding: 28px;
            transition: all 0.25s ease-in-out;
            background-color: var(--muted-bg);
            min-height: 100vh;
        }

        .dashboard-wrapper.minimized {
            margin-left: 60px;
        }

        /* Clean Permission Card */
        .permission-card {
            background: var(--card-bg);
            border-radius: 16px;
            padding: 28px;
            margin-bottom: 28px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .permission-card:hover {
            box-shadow: 0 12px 35px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }

        /* CLEAN VENUE HEADER - No red background */
        .venue-header {
            margin: -28px -28px 24px -28px;
            padding: 24px;
            background: linear-gradient(to right, #f8f9fa, #ffffff);
            border-bottom: 1px solid var(--border);
            border-radius: 16px 16px 0 0;
        }

        .venue-name {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--accent-1);
            margin: 0;
            letter-spacing: -0.5px;
        }

        .venue-location {
            font-size: 0.95rem;
            color: #666;
            margin-top: 6px;
            font-weight: 500;
        }

        /* Permissions Grid */
        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 18px;
            padding: 8px 0;
        }

        .permission-item {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 12px;
            border: 1px solid var(--border);
            transition: all 0.25s ease;
            display: flex;
            align-items: center;
            cursor: pointer;
        }

        .permission-item:hover {
            background: #fff;
            border-color: var(--accent-1);
            box-shadow: 0 4px 15px rgba(255,64,64,0.08);
            transform: translateY(-2px);
        }

        .permission-item input[type="checkbox"] {
            margin-right: 14px;
            transform: scale(1.3);
            cursor: pointer;
        }

        .permission-item label {
            font-weight: 600;
            cursor: pointer;
            flex: 1;
            margin-bottom: 0;
            color: var(--text-dark);
            font-size: 15px;
        }

        /* Save Button - Clean & Professional */
        .save-btn {
            background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
            border: none;
            color: white;
            padding: 14px 32px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 15px;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(255,64,64,0.25);
            letter-spacing: 0.5px;
        }

        .save-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(255,64,64,0.35);
        }

        /* Hero Header */
        .hero {
            background: linear-gradient(135deg, var(--accent-1), var(--accent-2));
            color: white;
            padding: 40px;
            border-radius: 16px;
            text-align: center;
            margin-bottom: 32px;
            box-shadow: 0 10px 30px rgba(255,64,64,0.2);
        }

        .hero h1 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        /* Back Button */
        .btn-custom {
            background: #fff;
            border: 2px solid var(--border);
            color: var(--text-dark);
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }

        .btn-custom:hover {
            border-color: var(--accent-1);
            color: var(--accent-1);
            transform: translateY(-2px);
        }

        /* Responsive */
        @media (max-width: 991.98px) {
            .dashboard-wrapper {
                margin-left: 0 !important;
                padding: 20px;
            }
        }

        @media (max-width: 575.98px) {
            .dashboard-wrapper { padding: 16px; }
            .hero { padding: 30px; }
            .hero h1 { font-size: 1.6rem; }
            .permissions-grid { grid-template-columns: 1fr; }
            .venue-name { font-size: 1.3rem; }
        }
    </style>
</head>

<body>
    <?php $this->load->view('superadmin/Include/Sidebar') ?>
    <?php $this->load->view('superadmin/Include/Navbar') ?>

    <div class="dashboard-wrapper" id="dashboardWrapper">
        <div class="container-fluid px-3">
            <!-- Hero -->
            <header class="hero text-center mb-5">
                <h1>Permission Management</h1>
                <p class="mb-0 opacity-90">Manage module access for all venues</p>
            </header>

            <!-- Back Button -->
            <div class="mb-4">
                <a href="<?= site_url('superadmin/dashboard') ?>" class="btn btn-custom">
                    <i class="bi bi-arrow-left-circle"></i> Back to Dashboard
                </a>
            </div>

            <!-- Venue Cards -->
            <?php foreach ($venues as $venue): ?>
                <div class="permission-card">
                    <div class="venue-header">
                        <h3 class="venue-name"><?= htmlspecialchars($venue['venue_name']) ?></h3>
                        <div class="venue-location">
                            <i class="bi bi-geo-alt-fill"></i> <?= htmlspecialchars($venue['location']) ?>
                        </div>
                    </div>

                    <form method="post" action="<?= site_url('superadmin/save_permissions/' . $venue['id']) ?>" class="center-form">
                        <div class="permissions-grid">
                            <?php foreach ($modules as $key => $label): ?>
                                <div class="permission-item">
                                    <input type="checkbox"
                                           name="permissions[<?= $key ?>]"
                                           value="1"
                                           id="perm-<?= $venue['id'] ?>-<?= $key ?>"
                                           <?= !empty($venue['permissions'][$key]) ? 'checked' : '' ?>>
                                    <label for="perm-<?= $venue['id'] ?>-<?= $key ?>">
                                        <?= htmlspecialchars($label) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="save-btn">
                                <i class="bi bi-check2-circle"></i> Save Permissions
                            </button>
                        </div>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="sidebar-backdrop" style="display:none;"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert -->
    <script>
        document.querySelectorAll('.center-form').forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                Swal.fire({
                    title: 'Saving permissions...',
                    icon: 'info',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
                this.submit();
            });
        });
    </script>

    <!-- SAME SIDEBAR TOGGLE SCRIPT AS DASHBOARD -->
    <script>
    (function () {
      const SIDEBAR_SELECTORS = '.sidebar, #sidebar, .main-sidebar';
      const TOGGLE_SELECTORS = '#sidebarToggle, .sidebar-toggle, [data-sidebar-toggle]';
      const WRAPPER_IDS = ['dashboardWrapper'];
      const DESKTOP_WIDTH_CUTOFF = 576;
      const SIDEBAR_OPEN_CLASS = 'active';
      const SIDEBAR_MIN_CLASS = 'minimized';
      const BODY_OVERLAY_CLASS = 'sidebar-open';

      const qs = s => document.querySelector(s);
      const qsa = s => Array.from(document.querySelectorAll(s));
      const sidebarEl = () => qs('#sidebar') || qs('.sidebar') || qs('.main-sidebar');
      const wrapperEl = () => WRAPPER_IDS.map(id => document.getElementById(id)).find(Boolean) || qs('.dashboard-wrapper');

      function isMobile() { return window.innerWidth <= DESKTOP_WIDTH_CUTOFF; }

      let backdrop = qs('.sidebar-backdrop');
      if (!backdrop) {
        backdrop = document.createElement('div');
        backdrop.className = 'sidebar-backdrop';
        backdrop.style.position = 'fixed';
        backdrop.style.inset = '0';
        backdrop.style.background = 'rgba(0,0,0,0.42)';
        backdrop.style.zIndex = '1070';
        backdrop.style.display = 'none';
        backdrop.style.opacity = '0';
        backdrop.style.transition = 'opacity .18s ease';
        document.body.appendChild(backdrop);
      }

      let lock = false;
      function lockFor(ms=320) { lock = true; clearTimeout(lock._t); lock._t = setTimeout(()=> lock=false, ms); }

      let lastInteractionAt = 0;
      const INTERACTION_GAP = 700;

      function openMobileSidebar() {
        const s = sidebarEl(); if (!s) return;
        s.classList.add(SIDEBAR_OPEN_CLASS);
        document.body.classList.add(BODY_OVERLAY_CLASS);
        document.body.style.overflow = 'hidden';
        backdrop.style.display = 'block';
        requestAnimationFrame(()=> backdrop.style.opacity = '1');
      }

      function closeMobileSidebar() {
        const s = sidebarEl(); if (s) s.classList.remove(SIDEBAR_OPEN_CLASS);
        document.body.classList.remove(BODY_OVERLAY_CLASS);
        document.body.style.overflow = '';
        backdrop.style.opacity = '0';
        setTimeout(()=> { if (!document.body.classList.contains(BODY_OVERLAY_CLASS)) backdrop.style.display = 'none'; }, 220);
      }

      function toggleDesktopSidebar() {
        const s = sidebarEl(); if (!s) return;
        const isMin = s.classList.toggle(SIDEBAR_MIN_CLASS);
        const w = wrapperEl(); if (w) w.classList.toggle('minimized', isMin);
        setTimeout(()=> window.dispatchEvent(new Event('resize')), 220);
      }

      function handleToggleEvent(e) {
        if (e && e.type === 'click' && (Date.now() - lastInteractionAt) < INTERACTION_GAP) return;
        if (lock) return;
        if (isMobile()) {
          lockFor(260);
          document.body.classList.contains(BODY_OVERLAY_CLASS) ? closeMobileSidebar() : openMobileSidebar();
        } else {
          lockFor(260);
          toggleDesktopSidebar();
        }
      }

      function wireToggleButtons() {
        qsa(TOGGLE_SELECTORS).forEach(el => {
          if (el.__sidebarToggleBound) return;
          el.__sidebarToggleBound = true;
          el.addEventListener('pointerdown', ev => { lastInteractionAt = Date.now(); handleToggleEvent(ev); }, { passive: true });
          el.addEventListener('click', ev => { lastInteractionAt = Date.now(); handleToggleEvent(ev); });
        });
      }

      document.addEventListener('pointerdown', ev => {
        if (ev.pointerType === 'touch' || ev.pointerType === 'pen') {
          const toggle = ev.target.closest && ev.target.closest(TOGGLE_SELECTORS);
          if (toggle) { lastInteractionAt = Date.now(); handleToggleEvent(ev); }
        }
      }, { passive: true });

      document.addEventListener('click', ev => {
        const toggle = ev.target.closest && ev.target.closest(TOGGLE_SELECTORS);
        if (toggle) handleToggleEvent(ev);
      });

      backdrop.addEventListener('click', closeMobileSidebar);
      document.addEventListener('keydown', ev => { if (ev.key === 'Escape' && document.body.classList.contains(BODY_OVERLAY_CLASS)) closeMobileSidebar(); });

      window.addEventListener('resize', () => {
        clearTimeout(window.resizeTimer);
        window.resizeTimer = setTimeout(() => { if (!isMobile()) closeMobileSidebar(); }, 120);
      });

      (function ensureFallbackToggle() {
        if (qs(TOGGLE_SELECTORS)) { wireToggleButtons(); return; }
        const navbar = qs('.navbar, header');
        if (!navbar) return;
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.id = 'sidebarToggle';
        btn.className = 'btn btn-sm btn-light sidebar-toggle';
        btn.innerHTML = '<i class="fas fa-bars"></i>';
        navbar.prepend(btn);
        wireToggleButtons();
      })();

      document.addEventListener('DOMContentLoaded', wireToggleButtons);
    })();
    </script>
</body>
</html>