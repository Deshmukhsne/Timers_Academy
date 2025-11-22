<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overall Analytics Report</title>
    <link rel="icon" href="<?= base_url('assets/Images/timeersbadmintonacademy_logo.jpg'); ?>">
    
    <!-- Fonts & Icons -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3"></script>

    <style>
        :root {
            --primary: #d32f2f;
            --accent: #e53935;
            --success: #27ae60;
            --danger: #c62828;
            --warning: #f57c00;
            --gray: #95a5a6;
            --light: #f8f9fa;
            --border: #dee2e6;
            --text: #2c3e50;
            --text-muted: #6c757d;
            --bg: #f5f7fa;
        }

        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            margin: 0;
            padding-top: 65px;
            min-height: 100vh;
        }

        .content-wrapper {
            margin-left: 250px;
            padding: 24px;
            transition: margin-left 0.3s ease;
        }
        .content-wrapper.minimized { margin-left: 60px; }

        .page-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border);
        }
        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            margin: 0;
        }
        .page-subtitle {
            color: var(--text-muted);
            font-size: 0.95rem;
            margin-top: 0.25rem;
        }

        .section-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 2rem;
            border-bottom: 1px solid var(--border);
            padding-bottom: 8px;
        }
        .section-tab {
            padding: 10px 16px;
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-muted);
            background: none;
            border: none;
            border-bottom: 3px solid transparent;
            cursor: pointer;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .section-tab.active {
            color: var(--primary);
            border-bottom-color: var(--accent);
            font-weight: 600;
        }
        .section-tab:hover:not(.active) { color: var(--primary); }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }
        .summary-card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.25rem;
            text-align: center;
        }
        .summary-value {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary);
        }
        .summary-label {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .chart-container {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 1.5rem;
            height: 340px;
            display: flex;
            flex-direction: column;
        }
        .chart-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 1rem;
            color: var(--primary);
        }
        .chart-container canvas {
            flex: 1;
            max-height: 240px !important;
        }

        .data-table-container {
            background: white;
            border: 1px solid var(--border);
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 30px;
        }
        .table-header {
            background: var(--light);
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid var(--border);
            flex-wrap: wrap;
            gap: 1rem;
        }
        .table-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin: 0;
        }
        .btn--primary {
            background: var(--accent);
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .btn--primary:hover { background: #c62828; }

        .filter-bar {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            align-items: center;
        }
        .filter-input, .filter-select {
            padding: 6px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.85rem;
        }
        .filter-input:focus, .filter-select:focus {
            outline: none;
            border-color: var(--accent);
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }
        .data-table th {
            background: #f1f3f5;
            color: var(--primary);
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 1px solid var(--border);
        }
        .data-table td {
            padding: 12px 16px;
            border-bottom: 1px solid #eee;
            font-size: 0.87rem;
        }
        .data-table tbody tr:hover { background: #f8f9fa; }

        .badge {
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .badge-success { background: #d4edda; color: #155724; }
        .badge-danger { background: #ffcdd2; color: #c62828; }
        .badge-warning { background: #fff3cd; color: #856404; }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 6px;
            padding: 1rem;
            background: white;
            border-top: 1px solid var(--border);
        }
        .pagination-btn {
            min-width: 36px;
            height: 36px;
            border: 1px solid var(--border);
            background: white;
            color: var(--text);
            border-radius: 6px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }
        .pagination-btn.active {
            background: var(--accent);
            color: white;
            border-color: var(--accent);
        }

        @media (max-width: 992px) {
            .content-wrapper { margin-left: 0 !important; padding: 16px; }
            .section-tabs { justify-content: center; }
        }
        @media (max-width: 576px) {
            .summary-value { font-size: 1.5rem; }
            .chart-container { height: 300px; }
            .chart-container canvas { max-height: 200px !important; }
            .table-header { flex-direction: column; gap: 0.5rem; align-items: stretch; }
            .btn--primary, .filter-bar { width: 100%; }
        }
    </style>
</head>
<body>
    <?php $this->load->view('superadmin/Include/Sidebar') ?>
    <?php $this->load->view('superadmin/Include/Navbar') ?>

    <div class="content-wrapper" id="contentWrapper">
        <div class="container-fluid">

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Overall Analytics Report</h1>
                <p class="page-subtitle">Click a section to explore detailed insights</p>
            </div>

            <!-- Section Tabs -->
            <div class="section-tabs">
                <button class="section-tab active" data-section="venue">Venue</button>
                <button class="section-tab" data-section="staff">Staff</button>
                <button class="section-tab" data-section="finance">Finance</button>
                <button class="section-tab" data-section="students">Students</button>
                <button class="section-tab" data-section="attendance">Attendance</button>
                <button class="section-tab" data-section="student_attendance">Student Attendance</button>
                <button class="section-tab" data-section="leaves">Leaves</button>
            </div>

            <!-- DYNAMIC CONTENT -->
            <div id="dynamic-content">

                <!-- VENUE -->
                <div id="venue-content">
                    <div class="summary-cards">
                        <div class="summary-card"><div class="summary-value" id="total-venues">-</div><div class="summary-label">Total Venues</div></div>
                        <div class="summary-card"><div class="summary-value" id="total-courts">-</div><div class="summary-label">Total Courts</div></div>
                        <div class="summary-card"><div class="summary-value" id="total-facilities">-</div><div class="summary-label">Total Facilities</div></div>
                        <div class="summary-card"><div class="summary-value" id="total-slots">-</div><div class="summary-label">Total Slots</div></div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-container">
                            <div class="chart-title">Facilities by Type</div>
                            <canvas id="facilitiesChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <div class="chart-title">Count of Slots According to Center</div>
                            <canvas id="slotsByCenterChart"></canvas>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Venue Details</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search..." data-table="venues">
                                <select class="filter-select" data-column="location" data-table="venues">
                                    <option value="">All Locations</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=venues') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="venuesTable">
                                <thead><tr><th>ID</th><th>Name</th><th>Location</th><th>Courts</th><th>Facilities</th><th>Slots</th><th>Plans</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="pagination" id="venuesPagination"></div>
                    </div>
                </div>

                <!-- STAFF -->
                <div id="staff-content" style="display: none;">
                    <div class="summary-cards">
                        <div class="summary-card"><div class="summary-value" id="total-staff">-</div><div class="summary-label">Total Staff</div></div>
                        <div class="summary-card"><div class="summary-value" id="active-staff">-</div><div class="summary-label">Active</div></div>
                        <div class="summary-card"><div class="summary-value" id="inactive-staff">-</div><div class="summary-label">Inactive</div></div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-container">
                            <div class="chart-title">Staff by Role</div>
                            <canvas id="staffRoleChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <div class="chart-title">Active vs Inactive</div>
                            <canvas id="staffStatusChart"></canvas>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Staff Details</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search name/email..." data-table="staff">
                                <select class="filter-select" data-column="role" data-table="staff">
                                    <option value="">All Roles</option>
                                </select>
                                <select class="filter-select" data-column="status" data-table="staff">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=staff') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="staffTable">
                                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Salary</th><th>Centers</th><th>Status</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="pagination" id="staffPagination"></div>
                    </div>
                </div>

                <!-- FINANCE -->
                <div id="finance-content" style="display: none;">
                    <div class="summary-cards">
                        <div class="summary-card"><div class="summary-value" id="revenue-week">₹0</div><div class="summary-label">This Week</div></div>
                        <div class="summary-card"><div class="summary-value" id="revenue-month">₹0</div><div class="summary-label">This Month</div></div>
                        <div class="summary-card"><div class="summary-value" id="revenue-year">₹0</div><div class="summary-label">This Year</div></div>
                        <div class="summary-card"><div class="summary-value" id="revenue-alltime">₹0</div><div class="summary-label">All Time</div></div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-container">
                            <div class="chart-title">Revenue by Center</div>
                            <canvas id="revenueChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <div class="chart-title">Expense Categories</div>
                            <canvas id="expenseChart"></canvas>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Center Revenue Summary</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search center..." data-table="revenue">
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=revenue') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="revenueTable">
                                <thead><tr><th>Center</th><th>Week</th><th>Month</th><th>Year</th><th>All-Time</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Recent Expenses</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search title/center..." data-table="expenses">
                                <select class="filter-select" data-column="category" data-table="expenses">
                                    <option value="">All Categories</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=expenses') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="expensesTable">
                                <thead><tr><th>ID</th><th>Center</th><th>Title</th><th>Date</th><th>Amount</th><th>Category</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- STUDENTS -->
                <div id="students-content" style="display: none;">
                    <div class="summary-cards">
                        <div class="summary-card"><div class="summary-value" id="total-students">-</div><div class="summary-label">Total Students</div></div>
                        <div class="summary-card"><div class="summary-value" id="active-students">-</div><div class="summary-label">Active</div></div>
                        <div class="summary-card"><div class="summary-value" id="expired-students">-</div><div class="summary-label">Expired</div></div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Student Details</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search name/email..." data-table="students">
                                <select class="filter-select" data-column="status" data-table="students">
                                    <option value="">All Status</option>
                                    <option value="Active">Active</option>
                                    <option value="Expired">Expired</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=students') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="studentsTable">
                                <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Venue</th><th>Plan</th><th>Status</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="pagination" id="studentsPagination"></div>
                    </div>
                </div>

                <!-- ATTENDANCE -->
                <div id="attendance-content" style="display: none;">
                    <div class="charts-grid">
                        <div class="chart-container">
                            <div class="chart-title">Monthly Attendance Trend</div>
                            <canvas id="attendanceMonthChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <div class="chart-title">Top 10 Staff Attendance</div>
                            <canvas id="attendanceStaffChart"></canvas>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Attendance Records</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search staff/date..." data-table="attendance">
                                <select class="filter-select" data-column="status" data-table="attendance">
                                    <option value="">All Status</option>
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=attendance') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="attendanceTable">
                                <thead><tr><th>ID</th><th>Staff Name</th><th>Role</th><th>Date</th><th>Status</th><th>Check In</th><th>Check Out</th><th>Minutes</th><th>Notes</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="pagination" id="attendancePagination"></div>
                    </div>
                </div>

                <!-- STUDENT ATTENDANCE -->
                <div id="student_attendance-content" style="display: none;">
                    <div class="summary-cards">
                        <div class="summary-card"><div class="summary-value" id="total-student-attendance">-</div><div class="summary-label">Total Records</div></div>
                        <div class="summary-card"><div class="summary-value" id="present-student-attendance">-</div><div class="summary-label">Present</div></div>
                        <div class="summary-card"><div class="summary-value" id="absent-student-attendance">-</div><div class="summary-label">Absent</div></div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-container">
                            <div class="chart-title">Student Attendance Trend (Last 6 Months)</div>
                            <canvas id="studentAttendanceMonthChart"></canvas>
                        </div>
                        <div class="chart-container">
                            <div class="chart-title">Top 10 Present Students</div>
                            <canvas id="studentAttendanceTopChart"></canvas>
                        </div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Student Attendance Records</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search student/date..." data-table="student_attendance">
                                <select class="filter-select" data-column="status" data-table="student_attendance">
                                    <option value="">All Status</option>
                                    <option value="Present">Present</option>
                                    <option value="Absent">Absent</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=student_attendance') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="studentAttendanceTable">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Student</th>
                                        <th>Center</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Check-In</th>
                                        <th>Check-Out</th>
                                        <th>Notes</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="pagination" id="studentAttendancePagination"></div>
                    </div>
                </div>

                <!-- LEAVES -->
                <div id="leaves-content" style="display: none;">
                    <div class="summary-cards">
                        <div class="summary-card"><div class="summary-value" id="total-leaves">-</div><div class="summary-label">Total Leaves</div></div>
                        <div class="summary-card"><div class="summary-value" id="pending-leaves">-</div><div class="summary-label">Pending</div></div>
                        <div class="summary-card"><div class="summary-value" id="approved-leaves">-</div><div class="summary-label">Approved</div></div>
                        <div class="summary-card"><div class="summary-value" id="rejected-leaves">-</div><div class="summary-label">Rejected</div></div>
                    </div>

                    <div class="charts-grid">
                        <div class="chart-container"><div class="chart-title">Leave Status</div><canvas id="leaveStatusChart"></canvas></div>
                        <div class="chart-container"><div class="chart-title">Leave Types</div><canvas id="leaveTypeChart"></canvas></div>
                        <div class="chart-container"><div class="chart-title">Leave by Role</div><canvas id="leaveRoleChart"></canvas></div>
                        <div class="chart-container"><div class="chart-title">Monthly Trend</div><canvas id="leaveMonthChart"></canvas></div>
                        <div class="chart-container"><div class="chart-title">Top Centers</div><canvas id="leaveCenterChart"></canvas></div>
                    </div>

                    <div class="data-table-container">
                        <div class="table-header">
                            <h5 class="table-title">Leave Records</h5>
                            <div class="filter-bar">
                                <input type="text" class="filter-input" placeholder="Search applicant/center..." data-table="leaves">
                                <select class="filter-select" data-column="status" data-table="leaves">
                                    <option value="">All Status</option>
                                    <option value="pending">Pending</option>
                                    <option value="approved">Approved</option>
                                    <option value="rejected">Rejected</option>
                                </select>
                                <select class="filter-select" data-column="leave_type" data-table="leaves">
                                    <option value="">All Types</option>
                                </select>
                            </div>
                            <a href="<?= base_url('analytics/export_csv?type=leaves') ?>" class="btn--primary">Export CSV</a>
                        </div>
                        <div class="table-responsive">
                            <table class="data-table" id="leavesTable">
                                <thead><tr><th>ID</th><th>Applicant</th><th>Role</th><th>Type</th><th>From</th><th>To</th><th>Reason</th><th>Center</th><th>Status</th></tr></thead>
                                <tbody></tbody>
                            </table>
                        </div>
                        <div class="pagination" id="leavesPagination"></div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        const BASE_URL = "<?= base_url(); ?>";
        let dashboardData = {};
        let currentSection = 'venue';
        let currentFilters = {};

        // Switch Section
        function switchSection(section) {
            $('.section-tab').removeClass('active');
            $(`.section-tab[data-section="${section}"]`).addClass('active');
            $('#dynamic-content > div').hide();
            $(`#${section}-content`).fadeIn(300);
            currentSection = section;
            currentFilters = {};

            if (section === 'venue') renderVenueCharts();
            if (section === 'staff') renderStaffCharts();
            if (section === 'finance') {
                renderFinanceCharts();
                renderTable('revenue', 1);
                renderTable('expenses', 1);
            }
            if (section === 'students') renderStudentsData();
            if (section === 'attendance') renderAttendanceCharts();
            if (section === 'student_attendance') renderStudentAttendanceCharts();
            if (section === 'leaves') renderLeaveCharts();

            if (section !== 'finance') {
                renderTable(getTableType(section), 1);
            }
            populateFilters(section);
        }

        $('.section-tab').on('click', function() {
            switchSection($(this).data('section'));
        });

        function getTableType(section) {
            const map = { 
                venue: 'venues', 
                staff: 'staff', 
                students: 'students', 
                attendance: 'attendance', 
                leaves: 'leaves',
                student_attendance: 'student_attendance'
            };
            return map[section] || 'venues';
        }

        function fetchDashboardData() {
            fetch(`${BASE_URL}analytics/get_dashboard_data`)
                .then(r => r.json())
                .then(data => {
                    dashboardData = data;
                    updateSummaryCards();
                    renderVenueCharts();
                    renderTable('venues', 1);
                    populateFilters('venue');
                })
                .catch(err => {
                    console.error('Failed to load dashboard:', err);
                    alert('Failed to load data');
                });
        }

        function updateSummaryCards() {
            $('#total-venues').text(dashboardData.total_venues || 0);
            $('#total-courts').text(dashboardData.total_courts || 0);
            $('#total-facilities').text(dashboardData.total_facilities || 0);
            $('#total-slots').text(dashboardData.total_slots || 0);

            $('#total-staff').text(dashboardData.total_staff || 0);
            $('#active-staff').text(dashboardData.active_staff || 0);
            $('#inactive-staff').text((dashboardData.total_staff || 0) - (dashboardData.active_staff || 0));

            const g = dashboardData.grand || {};
            $('#revenue-week').text(`₹${parseFloat(g.week || 0).toFixed(2)}`);
            $('#revenue-month').text(`₹${parseFloat(g.month || 0).toFixed(2)}`);
            $('#revenue-year').text(`₹${parseFloat(g.year || 0).toFixed(2)}`);
            $('#revenue-alltime').text(`₹${parseFloat(g.alltime || 0).toFixed(2)}`);

            const s = dashboardData.student_stats || {};
            $('#total-students').text(s.total || 0);
            $('#active-students').text(s.active || 0);
            $('#expired-students').text(s.expired || 0);

            $('#total-leaves').text(dashboardData.total_leaves || 0);
            $('#pending-leaves').text(dashboardData.pending_leaves || 0);
            $('#approved-leaves').text(dashboardData.approved_leaves || 0);
            $('#rejected-leaves').text(dashboardData.rejected_leaves || 0);

            // Student Attendance Summary
            const sa = dashboardData.student_attendance_stats || {};
            $('#total-student-attendance').text(sa.total || 0);
            $('#present-student-attendance').text(sa.present || 0);
            $('#absent-student-attendance').text(sa.absent || 0);
        }

        // CHARTS
        function renderVenueCharts() {
            destroyChart('facilitiesChart');
            const ctx1 = document.getElementById('facilitiesChart').getContext('2d');
            new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: dashboardData.facility_types.map(x => x.type),
                    datasets: [{ data: dashboardData.facility_types.map(x => x.count), backgroundColor: ['#d32f2f', '#e53935', '#c62828', '#b71c1c', '#8e0000'] }]
                },
                options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
            });

            destroyChart('slotsByCenterChart');
            const ctx2 = document.getElementById('slotsByCenterChart').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: dashboardData.slots_by_center.map(x => x.center_name),
                    datasets: [{
                        label: 'Slots Count',
                        data: dashboardData.slots_by_center.map(x => x.slot_count),
                        backgroundColor: '#d32f2f'
                    }]
                },
                options: {
                    responsive: true,
                    scales: { y: { beginAtZero: true } },
                    plugins: { legend: { display: false } }
                }
            });
        }

        function renderStaffCharts() {
            destroyChart('staffRoleChart');
            const ctx = document.getElementById('staffRoleChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dashboardData.staff_roles.map(x => x.role),
                    datasets: [{ label: 'Count', data: dashboardData.staff_roles.map(x => x.count), backgroundColor: '#d32f2f' }]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true } } }
            });

            destroyChart('staffStatusChart');
            const ctx2 = document.getElementById('staffStatusChart').getContext('2d');
            new Chart(ctx2, {
                type: 'doughnut',
                data: {
                    labels: ['Active', 'Inactive'],
                    datasets: [{ data: [dashboardData.active_staff, (dashboardData.total_staff - dashboardData.active_staff)], backgroundColor: ['#27ae60', '#c62828'] }]
                },
                options: { responsive: true }
            });
        }

        function renderFinanceCharts() {
            destroyChart('revenueChart');
            const ctx = document.getElementById('revenueChart').getContext('2d');
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: dashboardData.revenue_rows.map(x => x.center_name),
                    datasets: [
                        { label: 'Week', data: dashboardData.revenue_rows.map(x => x.week), backgroundColor: '#d32f2f' },
                        { label: 'Month', data: dashboardData.revenue_rows.map(x => x.month), backgroundColor: '#e53935' },
                        { label: 'Year', data: dashboardData.revenue_rows.map(x => x.year), backgroundColor: '#c62828' }
                    ]
                },
                options: { responsive: true, scales: { y: { beginAtZero: true } } }
            });

            destroyChart('expenseChart');
            const ctx2 = document.getElementById('expenseChart').getContext('2d');
            new Chart(ctx2, {
                type: 'pie',
                data: {
                    labels: dashboardData.expense_categories.map(x => x.category),
                    datasets: [{ data: dashboardData.expense_categories.map(x => x.total), backgroundColor: ['#c62828', '#8e0000', '#b71c1c'] }]
                },
                options: { responsive: true }
            });
        }

        function renderAttendanceCharts() {
            destroyChart('attendanceMonthChart');
            const months = dashboardData.attendance_by_month.map(x => x.month);
            const counts = dashboardData.attendance_by_month.map(x => x.present_count);
            const ctx = document.getElementById('attendanceMonthChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: { labels: months, datasets: [{ label: 'Present', data: counts, borderColor: '#27ae60', fill: false }] },
                options: { responsive: true }
            });

            destroyChart('attendanceStaffChart');
            const ctx2 = document.getElementById('attendanceStaffChart').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: dashboardData.attendance_by_staff.map(x => x.staff_name),
                    datasets: [{ label: 'Present Days', data: dashboardData.attendance_by_staff.map(x => x.present_days), backgroundColor: '#d32f2f' }]
                },
                options: { responsive: true }
            });
        }

        function renderStudentAttendanceCharts() {
            destroyChart('studentAttendanceMonthChart');
            const months = dashboardData.student_attendance_by_month.map(x => x.month);
            const present = dashboardData.student_attendance_by_month.map(x => x.present_count);
            const ctx1 = document.getElementById('studentAttendanceMonthChart').getContext('2d');
            new Chart(ctx1, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [
                        { label: 'Present', data: present, borderColor: '#27ae60', backgroundColor: 'rgba(39,174,96,0.1)', fill: true }
                    ]
                },
                options: { responsive: true }
            });

            destroyChart('studentAttendanceTopChart');
            const ctx2 = document.getElementById('studentAttendanceTopChart').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: dashboardData.top_student_attendance.map(x => x.student_name),
                    datasets: [{ label: 'Present Days', data: dashboardData.top_student_attendance.map(x => x.present_days), backgroundColor: '#d32f2f' }]
                },
                options: { responsive: true }
            });
        }

        function renderLeaveCharts() {
            destroyChart('leaveStatusChart');
            const ctx1 = document.getElementById('leaveStatusChart').getContext('2d');
            new Chart(ctx1, {
                type: 'doughnut',
                data: {
                    labels: dashboardData.leave_by_status.map(x => x.status),
                    datasets: [{ data: dashboardData.leave_by_status.map(x => x.count), backgroundColor: ['#f57c00', '#27ae60', '#c62828'] }]
                },
                options: { responsive: true }
            });

            destroyChart('leaveTypeChart');
            const ctx2 = document.getElementById('leaveTypeChart').getContext('2d');
            new Chart(ctx2, {
                type: 'bar',
                data: {
                    labels: dashboardData.leave_by_type.map(x => x.leave_type),
                    datasets: [{ data: dashboardData.leave_by_type.map(x => x.count), backgroundColor: '#d32f2f' }]
                },
                options: { responsive: true }
            });

            destroyChart('leaveRoleChart');
            const ctx3 = document.getElementById('leaveRoleChart').getContext('2d');
            new Chart(ctx3, {
                type: 'pie',
                data: {
                    labels: dashboardData.leave_by_role.map(x => x.role),
                    datasets: [{ data: dashboardData.leave_by_role.map(x => x.count), backgroundColor: ['#e53935', '#c62828'] }]
                },
                options: { responsive: true }
            });

            destroyChart('leaveMonthChart');
            const ctx4 = document.getElementById('leaveMonthChart').getContext('2d');
            new Chart(ctx4, {
                type: 'line',
                data: {
                    labels: dashboardData.leave_by_month.map(x => x.month),
                    datasets: [{ label: 'Leaves', data: dashboardData.leave_by_month.map(x => x.count), borderColor: '#c62828' }]
                },
                options: { responsive: true }
            });

            destroyChart('leaveCenterChart');
            const ctx5 = document.getElementById('leaveCenterChart').getContext('2d');
            new Chart(ctx5, {
                type: 'bar',
                data: {
                    labels: dashboardData.leave_by_center.map(x => x.center_name),
                    datasets: [{ data: dashboardData.leave_by_center.map(x => x.count), backgroundColor: '#d32f2f' }]
                },
                options: { responsive: true }
            });
        }

        function destroyChart(id) {
            const chart = Chart.getChart(id);
            if (chart) chart.destroy();
        }

        function renderStudentsData() { renderTable('students', 1); }

        // FILTER POPULATION
        function populateFilters(section) {
            const tables = section === 'finance' 
                ? ['revenue', 'expenses'] 
                : [getTableType(section)];

            tables.forEach(table => {
                const selectMap = {
                    venues: { location: [] },
                    staff: { role: [], status: ['Active', 'Inactive'] },
                    expenses: { category: [] },
                    students: { status: ['Active', 'Expired'] },
                    attendance: { status: ['Present', 'Absent'] },
                    leaves: { status: ['pending', 'approved', 'rejected'], leave_type: [] },
                    student_attendance: { status: ['Present', 'Absent'] }
                };

                if (!selectMap[table]) return;

                fetch(`${BASE_URL}analytics/get_table_data?type=${table}&page=1&per_page=1000`)
                    .then(r => r.json())
                    .then(data => {
                        const unique = {};
                        data.records.forEach(row => {
                            Object.keys(selectMap[table]).forEach(col => {
                                const val = row[col];
                                if (val && !unique[col]?.includes(val)) {
                                    unique[col] = unique[col] || [];
                                    unique[col].push(val);
                                }
                            });
                        });

                        Object.keys(selectMap[table]).forEach(col => {
                            const $select = $(`select[data-column="${col}"][data-table="${table}"]`);
                            $select.find('option:not(:first)').remove();
                            (unique[col] || []).sort().forEach(val => {
                                $select.append(`<option value="${val}">${val}</option>`);
                            });
                        });
                    });
            });
        }

        // TABLE RENDERING
        function renderTable(type, page = 1) {
            const search = $(`input[data-table="${type}"]`).val() || '';
            const filters = {};
            $(`select[data-table="${type}"]`).each(function() {
                const col = $(this).data('column');
                const val = $(this).val();
                if (val) filters[col] = val;
            });

            const params = new URLSearchParams({ type, page, per_page: 10, search, ...filters });
            fetch(`${BASE_URL}analytics/get_table_data?${params}`)
                .then(r => r.json())
                .then(data => {
                    const tbody = $(`#${type}Table tbody`);
                    tbody.empty();

                    if (!data.records || data.records.length === 0) {
                        tbody.append('<tr><td colspan="20" class="text-center text-muted py-4">No records found</td></tr>');
                        $(`#${type}Pagination`).empty();
                        return;
                    }

                    data.records.forEach(row => {
                        let tr = '';
                        if (type === 'venues') {
                            tr = `<tr><td>${row.id}</td><td>${row.venue_name}</td><td>${row.location}</td><td>${row.courts_count}</td><td>${row.facilities_count}</td><td>${row.slots_count}</td><td>${row.plans_count}</td></tr>`;
                        } else if (type === 'staff') {
                            tr = `<tr><td>${row.id}</td><td>${row.name}</td><td>${row.email}</td><td>${row.role}</td><td>₹${parseFloat(row.salary).toFixed(2)}</td><td>${row.center_names || '—'}</td><td><span class="badge ${row.active ? 'badge-success' : 'badge-danger'}">${row.status}</span></td></tr>`;
                        } else if (type === 'revenue') {
                            tr = `<tr><td>${row.center_name}</td><td>₹${parseFloat(row.week).toFixed(2)}</td><td>₹${parseFloat(row.month).toFixed(2)}</td><td>₹${parseFloat(row.year).toFixed(2)}</td><td>₹${parseFloat(row.alltime).toFixed(2)}</td></tr>`;
                        } else if (type === 'expenses') {
                            tr = `<tr><td>${row.id}</td><td>${row.center_name || 'N/A'}</td><td>${row.title}</td><td>${new Date(row.date).toLocaleDateString()}</td><td>₹${parseFloat(row.amount).toFixed(2)}</td><td>${row.category}</td></tr>`;
                        } else if (type === 'students') {
                            tr = `<tr><td>${row.id}</td><td>${row.name}</td><td>${row.email || '—'}</td><td>${row.phone}</td><td>${row.venue_name || '—'}</td><td>${row.plan_name || '—'}</td><td><span class="badge ${row.active ? 'badge-success' : 'badge-danger'}">${row.status}</span></td></tr>`;
                        } else if (type === 'attendance') {
                            tr = `<tr><td>${row.id}</td><td>${row.staff_name}</td><td>${row.role}</td><td>${new Date(row.date).toLocaleDateString()}</td><td><span class="badge ${row.status === 'Present' ? 'badge-success' : 'badge-danger'}">${row.status}</span></td><td>${row.check_in || '—'}</td><td>${row.check_out || '—'}</td><td>${row.minutes || '—'}</td><td>${row.notes || '—'}</td></tr>`;
                        } else if (type === 'leaves') {
                            const statusBadge = row.status === 'approved' ? 'badge-success' : row.status === 'rejected' ? 'badge-danger' : 'badge-warning';
                            tr = `<tr><td>${row.id}</td><td>${row.applicant_name}</td><td>${row.role}</td><td>${row.leave_type}</td><td>${new Date(row.from_date).toLocaleDateString()}</td><td>${new Date(row.to_date).toLocaleDateString()}</td><td>${row.reason || '—'}</td><td>${row.center_name || '—'}</td><td><span class="badge ${statusBadge}">${row.status.charAt(0).toUpperCase() + row.status.slice(1)}</span></td></tr>`;
                        } else if (type === 'student_attendance') {
                            tr = `<tr>
                                <td>${row.id}</td>
                                <td>${row.student_name}</td>
                                <td>${row.center_name}</td>
                                <td>${new Date(row.date).toLocaleDateString()}</td>
                                <td><span class="badge ${row.status === 'Present' ? 'badge-success' : 'badge-danger'}">${row.status}</span></td>
                                <td>${row.check_in || '—'}</td>
                                <td>${row.check_out || '—'}</td>
                                <td>${row.notes || '—'}</td>
                            </tr>`;
                        }
                        tbody.append(tr);
                    });

                    renderPagination(data.total_records, page, type);
                })
                .catch(err => {
                    console.error('Table load error:', err);
                    $(`#${type}Table tbody`).html('<tr><td colspan="20" class="text-center text-danger py-4">Error loading data</td></tr>');
                });
        }

        function renderPagination(total, page, type) {
            const perPage = 10;
            const pages = Math.ceil(total / perPage);
            const container = $(`#${type}Pagination`);
            container.empty();
            if (pages <= 1) return;
            for (let i = 1; i <= pages; i++) {
                $(`<button>`).addClass('pagination-btn').toggleClass('active', i === page).text(i).on('click', () => renderTable(type, i)).appendTo(container);
            }
        }

        // FILTER EVENTS
        $(document).on('input', '.filter-input', function() {
            const table = $(this).data('table');
            renderTable(table, 1);
        });

        $(document).on('change', '.filter-select', function() {
            const table = $(this).data('table');
            renderTable(table, 1);
        });

        $(document).ready(() => {
            fetchDashboardData();
            $('.section-tab[data-section="venue"]').addClass('active');
        });
    </script>
</body>
</html>