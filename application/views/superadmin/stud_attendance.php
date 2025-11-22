<!-- application/views/superadmin/stud_attendance.php -->
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Student Attendance</title>
  <link rel="icon" type="image/jpg" sizes="32x32" href="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>">

  <!-- UI libs -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root{
      --accent:#ff4040; --accent-dark:#470000; --muted:#f4f6f8;
      --grad:linear-gradient(135deg, var(--accent), var(--accent-dark));
      --sidebar-width:250px;
    }
    html,body{ width:100%; max-width:100%; overflow-x:hidden; }
    body{ background:var(--muted); font-family: system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial; color:#111; }

    /* layout (sidebar-aware) */
    .dashboard-wrapper{ margin-left:var(--sidebar-width); width:calc(100vw - var(--sidebar-width)); padding:20px; min-height:100vh; transition:.25s; }
    .dashboard-wrapper.minimized{ margin-left:60px; width:calc(100vw - 60px); }
    @media (max-width:991.98px){ .dashboard-wrapper{ margin-left:0 !important; width:100vw; padding:12px; } }

    /* hero */
    .page-hero{ border-radius:16px; border:1px solid #ffe1e1;
      background: radial-gradient(1000px 320px at -10% -20%, rgba(255,64,64,.22), transparent),
                  radial-gradient(800px 260px at 110% 0%, rgba(71,0,0,.18), transparent),
                  linear-gradient(90deg, #fff, #fff6f6);
      box-shadow:0 16px 40px rgba(255,64,64,.08);
      padding:14px 16px; margin-bottom:12px; overflow:hidden;
    }
    .page-title{ font-weight:800; letter-spacing:.2px; }

    /* toolbar */
    .toolbar{ position:sticky; top:12px; z-index:5; background:#fff; border:1px solid #e9ecef; border-radius:12px; padding:10px; box-shadow:0 8px 24px rgba(0,0,0,.05); overflow:hidden; }
    .btn-ghost{ border:1px solid #e9ecef; background:#fff; }
    .btn-ghost:hover{ background:#f8f8f8; }
    .btn-primary{ background:var(--grad); border:0; font-weight:700; }
    .btn-primary:hover{ filter:brightness(.96); }

    /* global search */
    .global-search{ max-width:680px; margin:0 auto; transition:all .25s ease; }
    .global-search .form-control{ height:42px; border-radius:50px; font-size:.9rem; padding-left:.5rem; border-color:#e3e3e3; }
    .global-search .input-group-text{ border-radius:50px 0 0 50px; background:#fff; border-color:#e3e3e3; }
    .global-search .form-control:focus{ border-color:var(--accent); box-shadow:0 0 0 3px rgba(255,64,64,.2); }

    /* cards & table */
    .card-lite{ background:#fff; border-radius:14px; border:1px solid #e9ecef; box-shadow:0 6px 20px rgba(0,0,0,.05); overflow:hidden; }
    .table thead{ background:#fff; }
    .table thead th{ position:sticky; top:0; background:#fff; z-index:2; }
    .table-hover tbody tr:hover{ background: rgba(255,64,64,.04); }
    .badge-status{ font-size:.8rem; }
    .staff-id{ color:var(--accent); font-weight:700; }

    .btn-compact{ padding:.32rem .6rem; font-size:.86rem; }
    .btn-reset{ border:1px solid #e9ecef; background:#fff; }
    .btn-reset:hover{ background:#f8f8f8; }

    /* compact time inputs inside table rows */
    .table .form-control-sm.checkin-input,
    .table .form-control-sm.checkout-input {
      height: 34px;
      padding: 4px 8px;
      max-width: 120px;
      display: inline-block;
      box-sizing: border-box;
      font-size: 0.9rem;
    }
    @media (max-width:576px){
      .table .form-control-sm.checkin-input,
      .table .form-control-sm.checkout-input { width:100%; max-width:100%; height:36px; }
    }

    /* Mobile-friendly table */
    @media (max-width:576px){
      .table thead{ display:none; }
      .table, .table tbody, .table tr, .table td{ display:block; width:100%; }
      .table tr{ margin-bottom:12px; border:1px solid #eaeaea; border-radius:8px; background:#fff; padding:8px; }
      .table td{ position:relative; text-align:right; padding:8px 10px; border:none; border-bottom:1px solid #f3f3f3; }
      .table td:before{ content:attr(data-label); position:absolute; left:10px; font-weight:600; color:#6c757d; }
      .table td:last-child{ border-bottom:none; }
    }
  </style>
</head>
<body>

  <!-- Sidebar & Navbar like Dashboard -->
  <?php $this->load->view('superadmin/Include/Sidebar') ?>
  <?php $this->load->view('superadmin/Include/Navbar') ?>

  <div class="dashboard-wrapper" id="dashboardWrapper">
    <div class="container-fluid">

      <!-- Hero -->
      <div class="page-hero">
        <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
          <div>
            <div class="page-title h5 mb-0"><i class="fa-solid fa-clipboard-check me-2"></i>Student Attendance</div>
            <small class="text-muted">Manual check-in / check-out (enter times)</small>
          </div>

          <!-- date + center + bulk actions + last synced -->
          <div class="d-flex gap-2 align-items-center">
            <input type="date" id="attDate" class="form-control form-control-sm" style="max-width: 160px;">

            <select id="centerSelect" class="form-select form-select-sm" style="max-width:220px;">
              <option value="">All Centers</option>
              <?php if (!empty($venues) && is_array($venues)): foreach($venues as $v): ?>
                <option value="<?= $v['id'] ?>"><?= htmlspecialchars($v['venue_name']) ?></option>
              <?php endforeach; endif; ?>
            </select>

            <div class="btn-group" role="group">
              <button id="bulkPresent" class="btn btn-compact btn-reset" title="Mark all present">Mark all Present</button>
              <button id="bulkAbsent" class="btn btn-compact btn-reset" title="Mark all absent">Mark all Absent</button>
              <button id="bulkCheckin" class="btn btn-compact btn-primary" title="Bulk check-in for all present">Bulk Check-In</button>
            </div>

            <div class="small text-muted" style="margin-left:6px;">
              Last synced: <span id="lastSynced">Never</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Toolbar: SINGLE GLOBAL SEARCH -->
      <div class="toolbar mb-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 w-100">
          <div class="flex-grow-1">
            <div class="input-group global-search">
              <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass"></i></span>
              <input id="tableSearch" type="text" class="form-control border-start-0" placeholder="Search student">
            </div>
          </div>
          <span class="badge bg-light text-dark rounded-pill px-3 py-2">Showing <b id="shownCount">0</b></span>
        </div>
      </div>

      <!-- Table card -->
      <div class="card-lite">
        <div class="table-responsive">
          <table class="table table-bordered table-hover mb-0" id="staffTable">
            <thead>
              <tr>
                <th style="width:60px;">ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th style="min-width:260px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($staff_list) && is_array($staff_list)): ?>
                <?php foreach ($staff_list as $index => $s): ?>
                  <?php
                    $id    = isset($s['id']) ? $s['id'] : '';
                    $name  = isset($s['name']) ? htmlspecialchars($s['name'], ENT_QUOTES, 'UTF-8') : '-';
                    $role  = isset($s['role']) ? htmlspecialchars($s['role'], ENT_QUOTES, 'UTF-8') : '-';
                    $slots = isset($s['slots']) && $s['slots'] !== '' ? htmlspecialchars($s['slots'], ENT_QUOTES, 'UTF-8') : '—';
                  ?>
                  <tr data-id="<?= $id ?>" data-role="<?= isset($s['role']) ? htmlspecialchars($s['role'],ENT_QUOTES,'UTF-8') : '' ?>">
                    <td data-label="ID" class="staff-id"><?= ($index + 1) ?></td>
                    <td data-label="Name"><?= $name ?></td>
                    <td data-label="Status" class="status-cell"><span class="badge bg-danger badge-status">Absent</span></td>

                    <td data-label="Check-In" class="checkin-cell">
                      <input type="time" step="60" class="form-control form-control-sm checkin-input" value="">
                    </td>

                    <td data-label="Check-Out" class="checkout-cell">
                      <input type="time" step="60" class="form-control form-control-sm checkout-input" value="">
                    </td>

                    <td data-label="Actions">
                      <div class="d-flex flex-wrap align-items-center gap-2">
                        <div class="form-check form-switch m-0">
                          <input class="form-check-input present-switch" type="checkbox" id="present<?= $id ?>">
                          <label class="form-check-label small" for="present<?= $id ?>">Present</label>
                        </div>
                        <button class="btn btn-primary btn-compact btn-action" disabled>Enter Check-In</button>
                        <button class="btn btn-compact btn-reset btn-clear" title="Clear times"><i class="fa-solid fa-rotate-left"></i></button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="8" class="text-center text-muted">No Student found in the database.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
        <div class="small text-muted d-flex justify-content-between flex-wrap p-2 border-top bg-white">
          <span>* Attendance is saved per date to the server.</span>
          <span id="recordsMeta">—</span>
        </div>
      </div>
    </div>
  </div>

  <div class="sidebar-backdrop" style="display:none;"></div>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // server-generated endpoints & CSRF
    const URL_GET  = '<?= site_url("stud_controller/get_by_date") ?>';
    const URL_SAVE = '<?= site_url("stud_controller/save") ?>';
    const CSRF = {
      name: '<?= $this->security->get_csrf_token_name(); ?>',
      hash: '<?= $this->security->get_csrf_hash(); ?>'
    };

    $(function(){
      // Helpers
      const pad2 = n => (n<10? "0"+n : ""+n);
      const now12 = () => { const d=new Date(); let h=d.getHours(); const m=pad2(d.getMinutes()); const am=h>=12?"PM":"AM"; h=h%12||12; return `${pad2(h)}:${m} ${am}`; };
      const todayISO = ()=> new Date().toISOString().slice(0,10);
      const curDate = ()=> $('#attDate').val() || todayISO();
      const curCenter = ()=> {
        const v = $('#centerSelect').val();
        if (v && v !== '') return v;
        const first = $('#centerSelect option[value!=""]').first().val();
        return first || '';
      };
      const dateKey = () => `attendanceSimple_v1_${curDate()}_${curCenter()}`;

      const shownCount = ()=> $('#shownCount').text($('#staffTable tbody tr:visible').length);

      function getState(){ try{ return JSON.parse(localStorage.getItem(dateKey())||'{}'); }catch(e){ return {}; } }
      function setState(st){ localStorage.setItem(dateKey(), JSON.stringify(st)); }

      // post with CSRF wrapper
      function postWithCSRF(url, data) {
        data = data || {};
        data[CSRF.name] = CSRF.hash;
        return $.post(url, data);
      }

      function serverFetchForDate(date, cb){
        postWithCSRF(URL_GET, { date: date, center_id: curCenter() })
          .done(function(res){
            if(res && res.csrfHash) CSRF.hash = res.csrfHash;
            if(res && res.status){ cb(null, res.data || {}); }
            else { cb(new Error(res && res.message ? res.message : 'Bad response')); }
          })
          .fail(function(xhr){ cb(new Error(xhr.statusText || 'Network error')); });
      }

      function serverSaveRow(payload, cb){
        payload = payload || {};
        payload[CSRF.name] = CSRF.hash;
        payload.center_id = payload.center_id || curCenter();
        // debug log
        console.log('POST ->', URL_SAVE, payload);
        $.post(URL_SAVE, payload)
          .done(function(res){
            console.log('SAVE done response:', res);
            if(res && res.csrfHash) CSRF.hash = res.csrfHash;
            if(cb) cb(null, res);
          })
          .fail(function(xhr){
            let body = xhr.responseText || xhr.statusText;
            console.error('SAVE fail', xhr.status, body);
            if(cb) cb(new Error(body || 'Network error'));
          });
      }

      // UI helpers
      function setBadge($row, status){
        const $b=$row.find('.badge-status');
        if(status==='Present'){ $b.removeClass('bg-danger').addClass('bg-success').text('Present'); }
        else{ $b.removeClass('bg-success').addClass('bg-danger').text('Absent'); }
      }

      function refreshAction($row){
        const present = $row.find('.present-switch').is(':checked');
        const ci = ($row.find('.checkin-input').val() || '').trim();
        const co = ($row.find('.checkout-input').val() || '').trim();
        const $btn = $row.find('.btn-action');
        if(!present){ $btn.prop('disabled', true).removeClass('btn-outline-primary').addClass('btn-primary').text('Enter Check-In'); return; }
        if(!ci){ $btn.prop('disabled', false).removeClass('btn-outline-primary').addClass('btn-primary').text('Enter Check-In'); }
        else if(!co){ $btn.prop('disabled', false).removeClass('btn-primary').addClass('btn-outline-primary').text('Enter Check-Out'); }
        else { $btn.prop('disabled', true).removeClass('btn-primary').addClass('btn-outline-primary').text('Checked-Out'); }
      }

      function renumber(){
        $("#staffTable tbody tr:visible").each((i,tr)=>$(tr).find(".staff-id").text(i+1));
        const total=$("#staffTable tbody tr").length, shown=$("#staffTable tbody tr:visible").length;
        $("#recordsMeta").text(`Showing ${shown} of ${total} Student`);
        shownCount();
      }

      function clearTimes($row){ $row.find('.checkin-input').val(''); $row.find('.checkout-input').val(''); }

      // Save single row (stores local + sends to server)
      function saveRow($row, opts = {}) {
        const st = getState(); const id = String($row.data('id'));

        // Read inputs
        const presentVal = !!$row.find('.present-switch').is(':checked');
        const checkinVal = $row.find('.checkin-input').val() || '';
        const checkoutVal = $row.find('.checkout-input').val() || '';

        st[id] = {
          present: presentVal,
          checkin: checkinVal === '' ? '—' : checkinVal,
          checkout: checkoutVal === '' ? '—' : checkoutVal
        };
        setState(st);

        const payload = {
          staff_id: id,
          member_id: id,
          date: curDate(),
          center_id: curCenter(),
          present: st[id].present ? 1 : 0,
          check_in_time: checkinVal,
          check_out_time: checkoutVal,
          notes: ''
        };

        serverSaveRow(payload, function(err, res){
          if(err || !res || !res.status){
            console.warn('Attendance save failed for staff', id, err || res);
            Swal.fire({icon:'warning',title:'Could not save to server',timer:1100,showConfirmButton:false});
            if (opts.onFail) opts.onFail(err || res);
            return;
          }
          // success: update last synced (timestamp)
          const ts = new Date().toLocaleString();
          $('#lastSynced').text(ts);
          if (opts.onSuccess) opts.onSuccess(res);
        });
      }

      // Load local then overwrite with server (per date+center)
      function loadAll(){
        // Local first
        const st = getState();
        $("#staffTable tbody tr").each(function(){
          const id = String($(this).data('id'));
          const r = st[id];
          if(r){
            $(this).find('.present-switch').prop('checked', !!r.present);
            setBadge($(this), r.present ? 'Present' : 'Absent');
            $(this).find('.checkin-input').val(r.checkin && r.checkin !== '—' ? r.checkin : '');
            $(this).find('.checkout-input').val(r.checkout && r.checkout !== '—' ? r.checkout : '');
          } else {
            $(this).find('.present-switch').prop('checked', false);
            setBadge($(this), 'Absent');
            $(this).find('.checkin-input').val('');
            $(this).find('.checkout-input').val('');
          }
          refreshAction($(this));
        });

        // Server second (truth)
        const d = curDate();
        serverFetchForDate(d, function(err, serverData){
          if(err){
            console.warn('Server fetch failed', err);
            renumber();
            return;
          }
          $("#staffTable tbody tr").each(function(){
            const id = String($(this).data('id'));
            if(serverData[id]){
              const r = serverData[id];
              const present = parseInt(r.present) ? true : false;
              $(this).find('.present-switch').prop('checked', present);
              setBadge($(this), present ? 'Present' : 'Absent');

              const server_ci = r.check_in_time || '';
              const server_co = r.check_out_time || '';
              if(server_ci) $(this).find('.checkin-input').val(server_ci);
              if(server_co) $(this).find('.checkout-input').val(server_co);

              refreshAction($(this));
              // mirror server to localStorage for this date+center
              saveRow($(this));
            }
          });
          renumber();
        });
      }

      // Init
      $('#attDate').val(todayISO());
      // default center to first if none selected
      if (!$('#centerSelect').val() || $('#centerSelect').val() === '') {
        const first = $('#centerSelect option[value!=""]').first().val();
        if (first) $('#centerSelect').val(first);
      }
      loadAll(); renumber();

      // change date
      $('#attDate').on('change', function(){
        $("#staffTable tbody tr").each(function(){
          $(this).find('.present-switch').prop('checked', false);
          setBadge($(this), 'Absent'); clearTimes($(this)); refreshAction($(this));
        });
        loadAll(); renumber();
      });

      // center change
      $('#centerSelect').on('change', function(){
        $("#staffTable tbody tr").each(function(){
          $(this).find('.present-switch').prop('checked', false);
          setBadge($(this), 'Absent'); clearTimes($(this)); refreshAction($(this));
        });
        loadAll(); renumber();
      });

      // single global search
      function applySearch(){
        const q = $('#tableSearch').val().toLowerCase();
        $("#staffTable tbody tr").each(function(){
          const text = $(this).text().toLowerCase();
          $(this).toggle(!q || text.includes(q));
        });
        renumber();
      }
      $('#tableSearch').on('input', applySearch);

      // present switch
      $(document).on('change', '.present-switch', function(){
        const $row=$(this).closest('tr');
        if(this.checked){
          setBadge($row,'Present'); refreshAction($row);
          Swal.fire({icon:'success',title:'Marked Present',timer:900,showConfirmButton:false});
        }else{
          const hasTimes = ($row.find('.checkin-input').val()||'').trim()!=='' || ($row.find('.checkout-input').val()||'').trim()!=='';
          if(hasTimes){
            Swal.fire({icon:'warning',title:'Mark Absent?',text:"This will clear today's Check-In/Out.",showCancelButton:true,confirmButtonText:'Yes, clear & mark absent'})
            .then(r=>{
              if(!r.isConfirmed){ $(this).prop('checked', true); return; }
              clearTimes($row); setBadge($row,'Absent'); refreshAction($row); saveRow($row);
              Swal.fire({icon:'info',title:'Marked Absent',timer:900,showConfirmButton:false});
            });
            return;
          }
          setBadge($row,'Absent'); refreshAction($row);
        }
        saveRow($row);
      });

      // unified action (focus inputs)
      $(document).on('click', '.btn-action', function(){
        const $row=$(this).closest('tr');
        if(!$row.find('.present-switch').is(':checked')){ Swal.fire({icon:'info',title:'Mark Present first'}); return; }
        const ci = ($row.find('.checkin-input').val() || '').trim();
        const co = ($row.find('.checkout-input').val() || '').trim();
        if(!ci){
          $row.find('.checkin-input').focus();
          return;
        } else if(!co){
          $row.find('.checkout-input').focus();
          return;
        } else {
          Swal.fire({icon:'info',title:'Already Checked-Out'});
        }
        refreshAction($row);
      });

      // input change/blur -> save
      $(document).on('change', '.checkin-input, .checkout-input', function(){
        const $row = $(this).closest('tr');
        refreshAction($row);
        saveRow($row);
      });
      $(document).on('blur', '.checkin-input, .checkout-input', function(){
        const $row = $(this).closest('tr');
        refreshAction($row);
        saveRow($row);
      });

      // clear times
      $(document).on('click', '.btn-clear', function(){
        const $row=$(this).closest('tr');
        Swal.fire({icon:'warning',title:'Clear times?',showCancelButton:true,confirmButtonText:'Yes, clear'})
        .then(r=>{
          if(!r.isConfirmed) return;
          clearTimes($row); refreshAction($row); saveRow($row);
          Swal.fire({icon:'success',title:'Cleared',timer:800,showConfirmButton:false});
        });
      });

      // Bulk: mark all present
      $('#bulkPresent').on('click', function(){
        Swal.fire({
          title: 'Mark all visible students as Present?',
          showCancelButton: true,
          confirmButtonText: 'Yes, mark present'
        }).then(r=>{
          if(!r.isConfirmed) return;
          const rows = $("#staffTable tbody tr:visible");
          let pending = rows.length;
          if(pending===0){ Swal.fire({icon:'info',title:'No students visible'}); return; }
          rows.each(function(){
            const $row = $(this);
            $row.find('.present-switch').prop('checked', true);
            setBadge($row,'Present');
            refreshAction($row);
            saveRow($row, { onSuccess: ()=>{ pending--; if(pending<=0){ $('#lastSynced').text(new Date().toLocaleString()); Swal.fire({icon:'success',title:'All marked present',timer:900,showConfirmButton:false}); } }});
          });
        });
      });

      // Bulk: mark all absent
      $('#bulkAbsent').on('click', function(){
        Swal.fire({
          title: 'Mark all visible students as Absent (clears times)?',
          showCancelButton: true,
          confirmButtonText: 'Yes, mark absent'
        }).then(r=>{
          if(!r.isConfirmed) return;
          const rows = $("#staffTable tbody tr:visible");
          let pending = rows.length;
          if(pending===0){ Swal.fire({icon:'info',title:'No students visible'}); return; }
          rows.each(function(){
            const $row = $(this);
            $row.find('.present-switch').prop('checked', false);
            setBadge($row,'Absent'); clearTimes($row); refreshAction($row);
            saveRow($row, { onSuccess: ()=>{ pending--; if(pending<=0){ $('#lastSynced').text(new Date().toLocaleString()); Swal.fire({icon:'success',title:'All marked absent',timer:900,showConfirmButton:false}); } }});
          });
        });
      });

      // Bulk: check-in for all present -> set time inputs to current HH:MM
      $('#bulkCheckin').on('click', function(){
        Swal.fire({
          title: 'Check-in current time for all PRESENT students?',
          showCancelButton: true,
          confirmButtonText: 'Yes, check-in'
        }).then(r=>{
          if(!r.isConfirmed) return;
          const rows = $("#staffTable tbody tr:visible").filter(function(){
            return $(this).find('.present-switch').is(':checked');
          });
          let pending = rows.length;
          if(pending===0){ Swal.fire({icon:'info',title:'No PRESENT students visible'}); return; }
          const now = new Date(); const hh = now.getHours(); const mm = now.getMinutes();
          const t = (hh<10? '0'+hh : hh) + ':' + (mm<10? '0'+mm : mm); // "HH:MM"
          rows.each(function(){
            const $row = $(this);
            if(($row.find('.checkin-input').val() || '').trim() === ''){
              $row.find('.checkin-input').val(t);
              refreshAction($row);
              saveRow($row, { onSuccess: ()=>{ pending--; if(pending<=0){ $('#lastSynced').text(new Date().toLocaleString()); Swal.fire({icon:'success',title:'Bulk checked-in',timer:900,showConfirmButton:false}); } }});
            } else {
              pending--;
            }
          });
        });
      });

      // Mobile labels
      function setupLabels(){
        if($(window).width()<576){
          $("#staffTable thead th").each(function(i){
            const label=$(this).text();
            $("#staffTable tbody tr").each(function(){
              $(this).find("td").eq(i).attr("data-label", label);
            });
          });
        }else{ $("#staffTable tbody td").removeAttr("data-label"); }
      }
      setupLabels(); $(window).on("resize", setupLabels);
    });
  </script>

  <!-- Sidebar controller (same as other pages) -->
  <script>
  (function () {
    const SIDEBAR_SELECTORS = '.sidebar, #sidebar, .main-sidebar';
    const TOGGLE_SELECTORS = '#sidebarToggle, .sidebar-toggle, [data-sidebar-toggle]';
    const WRAPPER_IDS = ['dashboardWrapper','financeWrap'];
    const DESKTOP_WIDTH_CUTOFF = 576;
    const SIDEBAR_OPEN_CLASS = 'active';
    const SIDEBAR_MIN_CLASS = 'minimized';
    const BODY_OVERLAY_CLASS = 'sidebar-open';
    const CSS_VAR = '--sidebar-width';
    const SIDEBAR_WIDTH_OPEN = '250px';
    const SIDEBAR_WIDTH_MIN = '60px';

    const qs = s => document.querySelector(s);
    const qsa = s => Array.from(document.querySelectorAll(s));
    const sidebarEl = () => qs('#sidebar') || qs('.sidebar') || qs('.main-sidebar');
    const wrapperEl = () => WRAPPER_IDS.map(id => document.getElementById(id)).find(Boolean) || qs('.wrap') || qs('.dashboard-wrapper');
    const isMobile = () => window.innerWidth <= DESKTOP_WIDTH_CUTOFF;

    let backdrop = qs('.sidebar-backdrop');
    if (!backdrop) { backdrop = document.createElement('div'); backdrop.className = 'sidebar-backdrop'; Object.assign(backdrop.style,{position:'fixed',inset:'0',background:'rgba(0,0,0,0.42)',zIndex:'10',display:'none',opacity:'0',transition:'opacity .18s ease'}); document.body.appendChild(backdrop); }

    let lock = false; const lockFor = (ms=320)=>{ lock=true; clearTimeout(lock._t); lock._t=setTimeout(()=>lock=false,ms); };
    let lastInteractionAt = 0; const INTERACTION_GAP = 700;

    function openMobileSidebar(){ const s = sidebarEl(); if (!s) return; s.classList.add(SIDEBAR_OPEN_CLASS); document.body.classList.add(BODY_OVERLAY_CLASS); document.body.style.overflow = 'hidden'; backdrop.style.display = 'block'; requestAnimationFrame(()=> backdrop.style.opacity = '1'); }
    function closeMobileSidebar(){ const s = sidebarEl(); if (s) s.classList.remove(SIDEBAR_OPEN_CLASS); document.body.classList.remove(BODY_OVERLAY_CLASS); document.body.style.overflow = ''; backdrop.style.opacity = '0'; setTimeout(()=>{ if(!document.body.classList.contains(BODY_OVERLAY_CLASS)) backdrop.style.display='none'; },220); }
    function toggleDesktopSidebar(){ const s = sidebarEl(); if (!s) return; const isMin = s.classList.toggle(SIDEBAR_MIN_CLASS); const w = wrapperEl(); if (w) w.classList.toggle('minimized', isMin); const nav = qs('.navbar'); if (nav) nav.classList.toggle('sidebar-minimized', isMin); document.documentElement.style.setProperty(CSS_VAR, isMin ? SIDEBAR_WIDTH_MIN : SIDEBAR_WIDTH_OPEN); document.dispatchEvent(new CustomEvent('sidebarToggle', { detail:{ minimized:isMin }})); setTimeout(()=> window.dispatchEvent(new Event('resize')), 220); }
    function handleToggleEvent(e){ if (e && e.type==='click' && (Date.now()-lastInteractionAt) < INTERACTION_GAP) return; if (lock) return; if (isMobile()){ lockFor(260); document.body.classList.contains(BODY_OVERLAY_CLASS) ? closeMobileSidebar() : openMobileSidebar(); } else { lockFor(260); toggleDesktopSidebar(); } }
    function wireToggleButtons(){ const toggles = qsa(TOGGLE_SELECTORS); toggles.forEach(el=>{ if (el.__sidebarToggleBound) return; el.__sidebarToggleBound = true; el.addEventListener('pointerdown', ev=>{ lastInteractionAt=Date.now(); handleToggleEvent(ev); }, {passive:true}); el.addEventListener('click', ev=>{ lastInteractionAt=Date.now(); handleToggleEvent(ev); }); });

    document.addEventListener('pointerdown', function (ev) { if (ev.pointerType==='touch' || ev.pointerType==='pen') { const t = ev.target.closest && ev.target.closest(TOGGLE_SELECTORS); if (t){ lastInteractionAt=Date.now(); handleToggleEvent(ev); } } }, {passive:true});
    document.addEventListener('click', function (ev) { const t = ev.target.closest && ev.target.closest(TOGGLE_SELECTORS); if (t) handleToggleEvent(ev); });
    backdrop.addEventListener('click', function(){ if (document.body.classList.contains(BODY_OVERLAY_CLASS)) closeMobileSidebar(); });
    document.addEventListener('click', function(e){ if (!isMobile()) return; const inside = e.target.closest && e.target.closest(SIDEBAR_SELECTORS); if (!inside) return; const a = e.target.closest && e.target.closest('a'); if (a && a.getAttribute('href') && a.getAttribute('href') !== '#') { setTimeout(closeMobileSidebar,160); } });
    document.addEventListener('keydown', function(ev){ if (ev.key==='Escape' && document.body.classList.contains(BODY_OVERLAY_CLASS)) closeMobileSidebar(); });

    let resizeTimer=null; window.addEventListener('resize', function(){ clearTimeout(resizeTimer); resizeTimer=setTimeout(function(){ if (!isMobile()){ closeMobileSidebar(); const s = sidebarEl(); const isMin = s && s.classList.contains(SIDEBAR_MIN_CLASS); document.documentElement.style.setProperty(CSS_VAR, isMin ? SIDEBAR_WIDTH_MIN : SIDEBAR_WIDTH_OPEN); } },120); });

    if (document.body.classList.contains(BODY_OVERLAY_CLASS)) { backdrop.style.display='block'; backdrop.style.opacity='1'; document.body.style.overflow='hidden'; }

    (function ensureFallbackToggle(){ const qsN = s=>document.querySelector(s); if (qsN(TOGGLE_SELECTORS)){ wireToggleButtons(); return; } const navbar = qsN('.navbar, header, .main-header, .topbar'); if (!navbar) return; const btn = document.createElement('button'); btn.type='button'; btn.id='sidebarToggle'; btn.className='btn btn-sm btn-light sidebar-toggle'; btn.setAttribute('aria-label','Toggle sidebar'); btn.style.marginRight='8px'; btn.innerHTML='<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6H20M4 12H20M4 18H20" stroke="#111" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>'; navbar.prepend(btn); wireToggleButtons(); })();

    document.addEventListener('DOMContentLoaded', wireToggleButtons);
  })();
  </script>
</body>
</html>