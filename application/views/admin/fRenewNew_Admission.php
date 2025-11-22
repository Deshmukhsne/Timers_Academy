<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Renewal Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap & Font Awesome -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="icon" type="image/jpg" sizes="32x32"
        href="<?php echo base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>">

    <style>
        :root {
            --accent: #ff4040;
            --accent-dark: #470000;
            --muted: #f4f6f8;
            --text-dark: #111111;
            --text-light: #ffffff;
        }

        body {
            background-color: var(--muted) !important;
            font-family: system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial !important;
            overflow-x: hidden;
        }

        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 250px;
            background-color: #333;
            color: white;
            padding-top: 20px;
            z-index: 1000;
            transition: width 0.3s ease-in-out;
        }

        .sidebar.minimized {
            width: 60px;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 250px;
            right: 0;
            color: white;
            padding: 10px;
            transition: left 0.3s ease-in-out, width 0.3s ease-in-out;
            background: white;
            z-index: 999;
        }

        .navbar.sidebar-minimized {
            left: 60px;
        }

        .content-wrapper {
            margin-left: 250px;
            padding: 10px 20px 20px 20px;
            transition: margin-left 0.3s ease-in-out;
        }

        .content-wrapper.minimized {
            margin-left: 60px;
        }

        .card {
            border: none;
            box-shadow: 0px 2px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
        }

        .card-header {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%) !important;
            color: var(--text-light) !important;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-dark) 100%) !important;
            border: none !important;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-secondary {
            background: #6c757d !important;
            border: none !important;
        }

        i.fas,
        i.far,
        i.fab {
            color: var(--accent) !important;
        }

        .table th {
            background-color: var(--accent-dark);
            color: var(--text-light);
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background-color: #e6ffe6;
            color: #28a745;
        }

        .status-expired {
            background-color: #ffe6e6;
            color: #dc3545;
        }

        .status-upcoming {
            background-color: #fff3cd;
            color: #856404;
        }

        .renew-btn {
            background: white !important;
            border: none !important;
        }

        .renew-btn:hover {
            opacity: 0.9;
        }

        .filter-section {
            display: none;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .page-item.active .page-link {
            background-color: var(--accent);
            border-color: var(--accent);
        }

        .page-link {
            color: var(--accent);
        }

        .page-link:hover {
            color: var(--accent-dark);
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -250px;
            }

            .sidebar.active {
                left: 0;
            }

            .navbar {
                left: 0;
            }

            .content-wrapper {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <?php $this->load->view('superadmin/Include/Sidebar') ?>
    <!-- Navbar -->
    <?php $this->load->view('superadmin/Include/Navbar') ?>

    <!-- Main Content -->
    <div class="content-wrapper" id="contentWrapper">
        <div class="container-fluid mt-4">
            <div class="card shadow">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0"><i class="fas fa-sync-alt mr-2"></i> Membership Renewals</h4>
                    <div>
                        <button class="btn btn-light btn-sm mr-2" id="filterBtn">
                            <i class="fas fa-filter mr-1"></i> Filter
                        </button>
                        <button class="btn btn-light btn-sm" id="exportBtn">
                            <i class="fas fa-download mr-1"></i> Export
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="filter-section" id="filterSection">
                        <div class="row">
                            <div class="col-md-3">
                                <label>Status</label>
                                <select class="form-control" id="statusFilter">
                                    <option value="">All Status</option>
                                    <option value="active">Active</option>
                                    <option value="expired">Expired</option>
                                    <option value="upcoming">Upcoming Renewal</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Plan Type</label>
                                <select class="form-control" id="planFilter">
                                    <option value="">All Plans</option>
                                    <option value="basic">Basic</option>
                                    <option value="premium">Premium</option>
                                    <option value="vip">VIP</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label>Renewal Date</label>
                                <input type="date" class="form-control" id="renewalDateFilter">
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button class="btn btn-primary btn-block" id="applyFilters">
                                    <i class="fas fa-check mr-1"></i> Apply
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Renewals Table -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover" id="renewalsTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Name</th>
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Renewal Date</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Renewal Modal -->
    <div class="modal fade" id="renewalModal" tabindex="-1" role="dialog" aria-labelledby="renewalModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="renewalModalLabel">Confirm Renewal</h5>
                    <button type="button" class="btn btn-light border-0" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to renew the membership for <strong id="memberName"></strong>?</p>
                    <p>Renewal Date: <span id="renewalDate" class="font-weight-bold"></span></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmRenewal">Proceed to Renewal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script>
        $(document).ready(function () {
            let renewalsData = [];

            fetchRenewalData();

            function fetchRenewalData() {
                $.ajax({
                    url: "<?php echo base_url('MemberController/getExpiringMembers'); ?>",
                    type: "GET",
                    dataType: "json",
                    success: function (response) {
                        if (response.status === "success" && response.members.length > 0) {
                            renewalsData = response.members.map(item => ({
                                id: item.id,
                                name: item.name,
                                plan: item.plan_name || "N/A",
                                startDate: item.plan_start_date || "N/A",
                                endDate: item.plan_end_date || "N/A",
                                renewalDate: item.plan_end_date || "N/A",
                                status: getStatus(item.plan_end_date)
                            }));
                            populateTable(renewalsData);
                        } else {
                            populateTable([]);
                        }
                    },
                    error: function () {
                        Swal.fire("Error", "Failed to fetch data.", "error");
                    }
                });
            }

            function getStatus(endDate) {
                const today = new Date();
                const end = new Date(endDate);
                const diffDays = Math.ceil((end - today) / (1000 * 60 * 60 * 24));
                if (diffDays < 0) return "expired";
                if (diffDays <= 3) return "upcoming";
                return "active";
            }

            function populateTable(data) {
                const tbody = $('#renewalsTable tbody');
                tbody.empty();
                if (data.length === 0) {
                    tbody.append(`<tr><td colspan="7" class="text-center text-muted py-4">
                        <i class="fas fa-info-circle fa-2x mb-2"></i><br>No expiring members found
                    </td></tr>`);
                    return;
                }

                data.forEach(item => {
                    const row = `
                        <tr>
                            <td>${item.name}</td>
                            <td>${formatDate(item.startDate)}</td>
                            <td>${formatDate(item.endDate)}</td>
                            <td>${formatDate(item.renewalDate)}</td>
                            <td><span class="status-badge ${getStatusClass(item.status)}">${capitalize(item.status)}</span></td>
                            <td><button class="btn btn-sm renew-btn renew-admission" data-id="${item.id}" data-name="${item.name}" data-plan="${item.plan}" data-renewal="${item.renewalDate}">
                                <i class="fas fa-sync-alt mr-1"></i></button></td>
                        </tr>`;
                    tbody.append(row);
                });
            }

            function formatDate(date) {
                if (!date) return "N/A";
                const d = new Date(date);
                return d.toLocaleDateString("en-GB");
            }

            function capitalize(str) {
                return str.charAt(0).toUpperCase() + str.slice(1);
            }

            function getStatusClass(status) {
                if (status === "active") return "status-active";
                if (status === "expired") return "status-expired";
                if (status === "upcoming") return "status-upcoming";
                return "";
            }

         $(document).on("click", ".renew-admission", function () {
    const memberId = $(this).data("id");  // ✅ Get member ID
    const memberName = $(this).data("name");
    const currentPlan = $(this).data("plan");
    const renewalDate = $(this).data("renewal");

    // Store the memberId temporarily (for use when confirming)
    $("#confirmRenewal").data("member-id", memberId);

    $("#memberName").text(memberName);
    $("#currentPlan").text(currentPlan);
    $("#renewalDate").text(formatDate(renewalDate));

    $("#renewalModal").modal("show");
});


           $("#confirmRenewal").on("click", function () {
    const memberId = $(this).data("member-id"); // ✅ Get stored ID

    $(this).html('<i class="fas fa-spinner fa-spin mr-1"></i> Redirecting...')
           .prop("disabled", true);

    // Redirect to renewal page with member_id in query string
    setTimeout(() => {
        window.location.href = "<?= base_url('superadmin/fNew_Admission?member_id='); ?>" + memberId;
    }, 1000);
});

        });
    </script>
</body>

</html>
