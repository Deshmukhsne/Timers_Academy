<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!-- application/views/superadmin/attendance.php (manual time entry using native time inputs like stud_attendance.php) -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Staff Attendance</title>
  <link rel="icon" type="image/jpg" sizes="32x32" href="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>">

  <!-- UI libs -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root{ --accent:#ff4040; --muted:#f4f6f8; --sidebar-width:250px; }
    html,body{ width:100%; max-width:100%; overflow-x:hidden; }
    body{ background:var(--muted); font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial; color:#111; }

    .dashboard-wrapper{ margin-left:var(--sidebar-width); width:calc(100vw - var(--sidebar-width)); padding:20px; min-height:100vh; }
    @media (max-width:991.98px){ .dashboard-wrapper{ margin-left:0 !important; width:100vw; padding:12px; } }

    .page-hero{ border-radius:12px; padding:14px; margin-bottom:12px; background:#fff; box-shadow:0 8px 20px rgba(0,0,0,.04); }
    .card-lite{ background:#fff; border-radius:12px; border:1px solid #e9ecef; box-shadow:0 6px 20px rgba(0,0,0,.05); overflow:hidden; }

    .btn-compact{ padding:.32rem .6rem; font-size:.86rem; }

    /* use native time inputs (compact) */
    .table .form-control-sm.checkin-input,
    .table .form-control-sm.checkout-input { height:34px; padding:4px 8px; max-width:120px; font-size:.9rem; }
    @media (max-width:576px){ .table .form-control-sm.checkin-input, .table .form-control-sm.checkout-input{ width:100%; } }
  </style>
</head>
<body>

  <?php $this->load->view('superadmin/Include/Sidebar') ?>
  <?php $this->load->view('superadmin/Include/Navbar') ?>

  <div class="dashboard-wrapper" id="dashboardWrapper">
    <div class="container-fluid">

      <div class="page-hero d-flex justify-content-between align-items-center">
        <div>
          <h5 class="mb-0"><i class="fa-solid fa-clipboard-check me-2"></i>Staff Attendance</h5>
          <small class="text-muted">Manual check-in / check-out (use native time picker)</small>
        </div>
        <input type="date" id="attDate" class="form-control form-control-sm" style="max-width:200px;">
      </div>

      <div class="card-lite">
        <div class="table-responsive">
          <table class="table table-bordered table-hover mb-0" id="staffTable">
            <thead>
              <tr>
                <th style="width:60px;">ID</th>
                <th>Name</th>
                <th>Role</th>
                <th>Shift</th>
                <th>Status</th>
                <th>Check-In</th>
                <th>Check-Out</th>
                <th style="min-width:240px;">Actions</th>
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
                  <tr data-id="<?= $id ?>">
                    <td class="staff-id"><?= ($index + 1) ?></td>
                    <td><?= $name ?></td>
                    <td><?= $role ?></td>
                    <td><?= $slots ?></td>
                    <td class="status-cell"><span class="badge bg-danger badge-status">Absent</span></td>

                    <!-- native time inputs: browser will give "HH:MM" (24h) -->
                    <td class="checkin-cell">
                      <input type="time" step="60" class="form-control form-control-sm checkin-input" value="">
                    </td>
                    <td class="checkout-cell">
                      <input type="time" step="60" class="form-control form-control-sm checkout-input" value="">
                    </td>

                    <td>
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
                <tr><td colspan="8" class="text-center text-muted">No staff found.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>

        <div class="small text-muted d-flex justify-content-between p-2 border-top">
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
  (function($){
    // endpoints
    var URL_GET  = '<?= site_url("attendance/get_by_date") ?>';
    var URL_SAVE = '<?= site_url("attendance/save") ?>';

    // CSRF token
    var CSRF = {
      name: '<?= $this->security->get_csrf_token_name(); ?>',
      hash: '<?= $this->security->get_csrf_hash(); ?>'
    };

    function todayISO(){ return new Date().toISOString().slice(0,10); }
    function curDate(){ return $('#attDate').val() || todayISO(); }
    function dateKey(){ return 'attendance_staff_v1_' + curDate(); }

    function getState(){ try{ return JSON.parse(localStorage.getItem(dateKey()) || '{}'); } catch(e){ return {}; } }
    function setState(st){ localStorage.setItem(dateKey(), JSON.stringify(st)); }

    function showServerError(jqXHR, extraMsg){
      var status = jqXHR.status || 'Unknown';
      var resp = jqXHR.responseText || '';
      console.error('AJAX error', status, resp);
      var short = (resp.length > 400) ? resp.slice(0,400) + '... (truncated)' : resp;
      Swal.fire({
        icon: 'error',
        title: 'Server Error: ' + status,
        html: '<div style="text-align:left;max-height:240px;overflow:auto;white-space:pre-wrap;border:1px solid #eee;padding:8px;background:#fafafa;">' +
              $('<div>').text(short).html() +
              '</div><div style="margin-top:8px;color:#666;">' + (extraMsg||'') + '</div>',
        width: 700
      });
    }

    function ajaxPostJson(url, data, successCb, errorCb){
      data = data || {};
      data[CSRF.name] = CSRF.hash;
      $.ajax({
        url: url,
        method: 'POST',
        data: data,
        dataType: 'json',
        timeout: 15000
      }).done(function(res){
        if(res && res.csrfHash) { CSRF.hash = res.csrfHash; }
        successCb && successCb(res);
      }).fail(function(jqXHR, textStatus){
        errorCb && errorCb(jqXHR, textStatus);
      });
    }

    function setBadge($row, present){
      var $b = $row.find('.badge-status');
      if(present){ $b.removeClass('bg-danger').addClass('bg-success').text('Present'); }
      else { $b.removeClass('bg-success').addClass('bg-danger').text('Absent'); }
    }

    function refreshAction($row){
      var present = $row.find('.present-switch').is(':checked');
      var ci = ($row.find('.checkin-input').val() || '').trim();
      var co = ($row.find('.checkout-input').val() || '').trim();
      var $btn = $row.find('.btn-action');
      if(!present){ $btn.prop('disabled', true).text('Enter Check-In'); return; }
      if(!ci){ $btn.prop('disabled', false).text('Enter Check-In'); }
      else if(!co){ $btn.prop('disabled', false).text('Enter Check-Out'); }
      else { $btn.prop('disabled', true).text('Checked-Out'); }
    }

    function renumber(){
      $('#staffTable tbody tr:visible').each(function(i,tr){ $(tr).find('.staff-id').text(i+1); });
      var total = $('#staffTable tbody tr').length;
      var shown = $('#staffTable tbody tr:visible').length;
      $('#recordsMeta').text('Showing ' + shown + ' of ' + total + ' staff');
    }

    function clearTimes($row){
      $row.find('.checkin-input').val('');
      $row.find('.checkout-input').val('');
    }

    // Save single row
    function saveRow($row, cb){
      cb = cb || function(){};
      var st = getState();
      var id = String($row.data('id'));

      var presentVal = !!$row.find('.present-switch').is(':checked');
      var checkinVal = $row.find('.checkin-input').val() || '';
      var checkoutVal = $row.find('.checkout-input').val() || '';

      st[id] = {
        present: presentVal,
        checkin: checkinVal === '' ? '—' : checkinVal,
        checkout: checkoutVal === '' ? '—' : checkoutVal
      };
      setState(st);

      var payload = {
        staff_id: id,
        member_id: id,
        date: curDate(),
        present: st[id].present ? 1 : 0,
        check_in_time: checkinVal,   // format "HH:MM" from input[type=time]
        check_out_time: checkoutVal,
        notes: ''
      };

      ajaxPostJson(URL_SAVE, payload, function(res){
        if(!res || !res.status){
          var msg = (res && res.message) ? res.message : 'Save failed';
          console.warn('save failed', res);
          Swal.fire({icon:'warning', title:'Save failed', text: msg});
          return cb(new Error(msg));
        }
        // success
        $('#recordsMeta').text('Saved: ' + new Date().toLocaleString());
        cb(null, res);
      }, function(jqXHR){
        showServerError(jqXHR, 'Could not save attendance. See console for full response.');
        cb(new Error('server error'));
      });
    }

    function serverFetchForDate(date, cb){
      ajaxPostJson(URL_GET, { date: date }, function(res){
        if(res && res.status){ cb(null, res.data || {}); }
        else { cb(new Error((res && res.message) ? res.message : 'Bad response')); }
      }, function(jqXHR){
        cb(new Error('Network/server error: ' + (jqXHR.status || 'unknown')));
      });
    }

    // Load local then server
    function loadAll(){
      var st = getState();
      $('#staffTable tbody tr').each(function(){
        var id = String($(this).data('id'));
        var r = st[id];
        if(r){
          $(this).find('.present-switch').prop('checked', !!r.present);
          setBadge($(this), !!r.present);
          $(this).find('.checkin-input').val((r.checkin && r.checkin !== '—') ? r.checkin : '');
          $(this).find('.checkout-input').val((r.checkout && r.checkout !== '—') ? r.checkout : '');
        } else {
          $(this).find('.present-switch').prop('checked', false);
          setBadge($(this), false);
          $(this).find('.checkin-input, .checkout-input').val('');
        }
        refreshAction($(this));
      });

      var d = curDate();
      serverFetchForDate(d, function(err, serverData){
        if(err){
          console.warn('Server fetch failed', err);
          renumber();
          return;
        }
        $('#staffTable tbody tr').each(function(){
          var id = String($(this).data('id'));
          if(serverData[id]){
            var r = serverData[id];
            var present = parseInt(r.present) ? true : false;
            $(this).find('.present-switch').prop('checked', present);
            setBadge($(this), present);
            var server_ci = r.check_in_time ? (r.check_in_time.slice(0,5)) : '';
            var server_co = r.check_out_time ? (r.check_out_time.slice(0,5)) : '';
            if(server_ci) $(this).find('.checkin-input').val(server_ci);
            if(server_co) $(this).find('.checkout-input').val(server_co);
            refreshAction($(this));
            // mirror server to local
            saveRow($(this), function(){});
          }
        });
        renumber();
      });
    }

    // init
    $('#attDate').val(todayISO());
    loadAll();
    renumber();

    // events
    $('#attDate').on('change', function(){
      $('#staffTable tbody tr').each(function(){
        $(this).find('.present-switch').prop('checked', false);
        setBadge($(this), false);
        clearTimes($(this));
        refreshAction($(this));
      });
      loadAll();
      renumber();
    });

    // search - keep simple (same as stud view)
    $(document).on('input', '#tableSearch', function(){
      var q = $(this).val().toLowerCase();
      $('#staffTable tbody tr').each(function(){
        var text = $(this).text().toLowerCase();
        $(this).toggle(!q || text.indexOf(q) !== -1);
      });
      renumber();
    });

    // present toggle
    $(document).on('change', '.present-switch', function(){
      var $row = $(this).closest('tr');
      if(this.checked){
        setBadge($row, true);
        refreshAction($row);
        Swal.fire({icon:'success', title:'Marked Present', timer:900, showConfirmButton:false});
      } else {
        var hasTimes = ($row.find('.checkin-input').val()||'').trim() !== '' || ($row.find('.checkout-input').val()||'').trim() !== '';
        if(hasTimes){
          Swal.fire({
            icon:'warning', title:'Mark Absent?', text:"This will clear today's Check-In/Out.",
            showCancelButton:true, confirmButtonText:'Yes, clear & mark absent'
          }).then(function(r){
            if(!r.isConfirmed){ $row.find('.present-switch').prop('checked', true); return; }
            clearTimes($row); setBadge($row, false); refreshAction($row);
            saveRow($row);
            Swal.fire({icon:'info', title:'Marked Absent', timer:900, showConfirmButton:false});
          });
          return;
        }
        setBadge($row, false);
        refreshAction($row);
      }
      saveRow($row);
    });

    // action button - focus inputs
    $(document).on('click', '.btn-action', function(){
      var $row = $(this).closest('tr');
      if(!$row.find('.present-switch').is(':checked')){ Swal.fire({icon:'info', title:'Mark Present first'}); return; }
      var ci = ($row.find('.checkin-input').val()||'').trim();
      var co = ($row.find('.checkout-input').val()||'').trim();
      if(!ci){ $row.find('.checkin-input').focus(); return; }
      if(!co){ $row.find('.checkout-input').focus(); return; }
      Swal.fire({icon:'info', title:'Already Checked-Out'});
    });

    // time inputs change -> save
    $(document).on('change blur', '.checkin-input, .checkout-input', function(){
      var $row = $(this).closest('tr');
      refreshAction($row);
      saveRow($row);
    });

    // clear
    $(document).on('click', '.btn-clear', function(){
      var $row = $(this).closest('tr');
      Swal.fire({icon:'warning', title:'Clear times?', showCancelButton:true, confirmButtonText:'Yes, clear'}).then(function(r){
        if(!r.isConfirmed) return;
        clearTimes($row); refreshAction($row); saveRow($row);
        Swal.fire({icon:'success', title:'Cleared', timer:800, showConfirmButton:false});
      });
    });

  })(jQuery);
  </script>

</body>
</html>