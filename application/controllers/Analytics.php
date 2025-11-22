<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Analytics_model');
        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') !== 'superadmin') {
            redirect('login');
        }
    }

    public function index() {
        $this->load->view('superadmin/analytics/overall_report');
    }

    public function get_dashboard_data() {
        $revenue_rows = $this->Analytics_model->get_revenue_summary();
        $grand = ['week' => 0, 'month' => 0, 'year' => 0, 'alltime' => 0];

        foreach ($revenue_rows as &$r) {
            $r['week'] = (float)($r['week'] ?? 0);
            $r['month'] = (float)($r['month'] ?? 0);
            $r['year'] = (float)($r['year'] ?? 0);
            $r['alltime'] = (float)($r['alltime'] ?? 0);
            $grand['week'] += $r['week'];
            $grand['month'] += $r['month'];
            $grand['year'] += $r['year'];
            $grand['alltime'] += $r['alltime'];
        }

        $data = [
            'total_venues' => $this->Analytics_model->get_total_venues(),
            'total_courts' => $this->Analytics_model->get_total_courts(),
            'slots_by_center' => $this->Analytics_model->get_slots_by_center(),
            'total_facilities' => $this->Analytics_model->get_total_facilities(),
            'total_slots' => $this->Analytics_model->get_total_slots(),
            'total_plans' => $this->Analytics_model->get_total_plans(),
            'total_staff' => $this->Analytics_model->get_total_staff(),
            'active_staff' => $this->Analytics_model->get_active_staff(),
            'facility_types' => $this->Analytics_model->get_facility_types(),
            'court_types' => $this->Analytics_model->get_court_types(),
            'staff_roles' => $this->Analytics_model->get_staff_roles(),
            'revenue_rows' => $revenue_rows,
            'expense_categories' => $this->Analytics_model->get_expense_categories(),
            'attendance_by_month' => $this->Analytics_model->get_attendance_by_month(),
            'attendance_by_staff' => $this->Analytics_model->get_attendance_by_staff(),
            'grand' => $grand,
            'student_stats' => $this->Analytics_model->get_student_stats(),

            'total_leaves'      => $this->Analytics_model->get_total_leaves(),
            'pending_leaves'    => $this->Analytics_model->get_pending_leaves(),
            'approved_leaves'   => $this->Analytics_model->get_approved_leaves(),
            'rejected_leaves'   => $this->Analytics_model->get_rejected_leaves(),
            'leave_by_status'   => $this->Analytics_model->get_leave_by_status(),
            'leave_by_type'     => $this->Analytics_model->get_leave_by_type(),
            'leave_by_role'     => $this->Analytics_model->get_leave_by_role(),
            'leave_by_month'    => $this->Analytics_model->get_leave_by_month(),
            'leave_by_center'   => $this->Analytics_model->get_leave_by_center(),

            // NEW: Student Attendance
            'student_attendance_stats' => $this->Analytics_model->get_student_attendance_stats(),
            'student_attendance_by_month' => $this->Analytics_model->get_student_attendance_by_month(),
            'top_student_attendance' => $this->Analytics_model->get_top_student_attendance()
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function get_table_data() {
        $type = $this->input->get('type');
        $page = max(1, (int)$this->input->get('page'));
        $per_page = 10;
        $search = trim($this->input->get('search') ?? '');
        $filters = $this->input->get();
        $response = ['records' => [], 'total_records' => 0];

        $offset = ($page - 1) * $per_page;

        $apply_search = function($builder, $search, $columns) {
            if (!$search) return;
            $builder->group_start();
            foreach ($columns as $col) {
                $builder->or_like($col, $search);
            }
            $builder->group_end();
        };

        $apply_filters = function($builder, $filters) {
            foreach ($filters as $k => $v) {
                if (in_array($k, ['type','page','per_page','search'])) continue;
                if ($v !== '' && $v !== null) {
                    $builder->where($k, $v);
                }
            }
        };

        if ($type === 'venues') {
            $this->db->select('v.id, v.venue_name, v.location,
                (SELECT COUNT(*) FROM venue_courts vc WHERE vc.venue_id = v.id) as courts_count,
                (SELECT COUNT(*) FROM venue_facilities vf WHERE vf.venue_id = v.id) as facilities_count,
                (SELECT COUNT(*) FROM venue_slots vs WHERE vs.venue_id = v.id) as slots_count,
                (SELECT COUNT(*) FROM membership_plans mp WHERE mp.venue_id = v.id) as plans_count', false)
                ->from('venues v');

            $apply_search($this->db, $search, ['v.venue_name', 'v.location']);
            $apply_filters($this->db, $filters);

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

            $response['records'] = $this->db->limit($per_page, $offset)->get()->result_array();

        } elseif ($type === 'staff') {
            $this->db->select('s.id, s.name, s.email, s.role, s.salary, s.centers, s.active,
                CASE WHEN s.active = 1 THEN "Active" ELSE "Inactive" END as status', false)
                ->from('staff s');

            $apply_search($this->db, $search, ['s.name', 's.email']);
            $apply_filters($this->db, $filters);

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

            $records = $this->db->limit($per_page, $offset)->get()->result_array();
            foreach ($records as &$row) {
                $center_names = [];
                if (!empty($row['centers'])) {
                    $ids = json_decode($row['centers'], true) ?: [];
                    foreach ($ids as $cid) {
                        $name = $this->db->select('venue_name')->where('id', $cid)->get('venues')->row('venue_name');
                        if ($name) $center_names[] = $name;
                    }
                }
                $row['center_names'] = implode(', ', $center_names);
                unset($row['centers']);
            }
            $response['records'] = $records;

        } elseif ($type === 'revenue') {
            $data = $this->Analytics_model->get_revenue_summary();
            if ($search) {
                $data = array_filter($data, fn($r) => stripos($r['center_name'], $search) !== false);
            }
            $response['total_records'] = count($data);
            $response['records'] = array_slice($data, $offset, $per_page);

        } elseif ($type === 'expenses') {
            $this->db->select('e.id, e.title, e.date, e.amount, e.category, v.venue_name as center_name')
                ->from('expenses e')
                ->join('venues v', 'v.id = e.center_id', 'left');

            $apply_search($this->db, $search, ['e.title', 'v.venue_name']);
            $apply_filters($this->db, $filters);

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

            $response['records'] = $this->db->order_by('e.date', 'DESC')
                                            ->limit($per_page, $offset)
                                            ->get()->result_array();

        } elseif ($type === 'students') {
            $this->db->select('m.id, m.name, m.email, m.phone, v.venue_name, mp.membership_name as plan_name,
                CASE WHEN ms.plan_end_date >= CURDATE() THEN "Active" ELSE "Expired" END as status', false)
                ->from('members m')
                ->join('member_subscription ms', 'ms.member_id = m.id', 'left')
                ->join('membership_plans mp', 'mp.id = ms.plan_id', 'left')
                ->join('venues v', 'v.id = ms.venue_id', 'left')
                ->group_by('m.id');

            $apply_search($this->db, $search, ['m.name', 'm.email', 'm.phone']);
            if (!empty($filters['status'])) {
                $this->db->having('status', $filters['status']);
            }

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

            $response['records'] = $this->db->order_by('m.id', 'DESC')
                                            ->limit($per_page, $offset)
                                            ->get()->result_array();

        } elseif ($type === 'attendance') {
            $this->db->select('a.id, s.name as staff_name, s.role, a.date,
                CASE WHEN a.present = 1 THEN "Present" ELSE "Absent" END as status,
                a.check_in_time as check_in, a.check_out_time as check_out,
                a.worked_minutes as minutes, a.notes', false)
                ->from('attendance a')
                ->join('staff s', 's.id = a.staff_id', 'left');

            $apply_search($this->db, $search, ['s.name', 'a.date']);
            if (!empty($filters['status'])) {
                $this->db->where('a.present', $filters['status'] === 'Present' ? 1 : 0);
            }

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

            $response['records'] = $this->db->order_by('a.date', 'DESC')
                                            ->limit($per_page, $offset)
                                            ->get()->result_array();

        } elseif ($type === 'leaves') {
            $this->db->select('l.id, l.applicant_name, l.role, l.leave_type, l.from_date, l.to_date, l.reason, v.venue_name as center_name, l.status')
                ->from('leaves l')
                ->join('venues v', 'v.id = l.center_id', 'left');

                
            $apply_search($this->db, $search, ['l.applicant_name', 'v.venue_name']);
            $apply_filters($this->db, $filters);

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

                       $response['records'] = $this->db->order_by('l.created_at', 'DESC')
                                            ->limit($per_page, $offset)
                                            ->get()->result_array();
                                            

        } elseif ($type === 'student_attendance') {
            // NEW: Student Attendance Table Data
            $this->db->select('a.id, m.name as student_name, v.venue_name as center_name, a.date,
                CASE WHEN a.present = 1 THEN "Present" ELSE "Absent" END as status,
                a.check_in_time as check_in, a.check_out_time as check_out, a.notes', false)
                ->from('attendance_records a')
                ->join('members m', 'm.id = a.member_id', 'left')
                ->join('venues v', 'v.id = a.center_id', 'left');

            $apply_search($this->db, $search, ['m.name', 'a.date', 'v.venue_name']);
            $apply_filters($this->db, $filters);

            $total_query = clone $this->db;
            $response['total_records'] = $total_query->count_all_results();

            $response['records'] = $this->db->order_by('a.date', 'DESC')
                                            ->limit($per_page, $offset)
                                            ->get()->result_array();
        }

        header('Content-Type: application/json');
        echo json_encode($response);
    }

    public function export_csv() {
        $type = $this->input->get('type');
        $this->load->dbutil();
        $this->load->helper('download');

        $query = null;
        $filename = '';
        $manual_csv = false;
        $csv_data = '';

        if ($type === 'venues') {
            $query = $this->db->select('v.id, v.venue_name, v.location,
                    (SELECT COUNT(*) FROM venue_courts vc WHERE vc.venue_id = v.id) as courts_count,
                    (SELECT COUNT(*) FROM venue_facilities vf WHERE vf.venue_id = v.id) as facilities_count,
                    (SELECT COUNT(*) FROM venue_slots vs WHERE vs.venue_id = v.id) as slots_count,
                    (SELECT COUNT(*) FROM membership_plans mp WHERE mp.venue_id = v.id) as plans_count', false)
                ->from('venues v')->get();
            $filename = 'venues.csv';

        } elseif ($type === 'staff') {
            $staff = $this->Analytics_model->get_staff_details(1, 10000);
            $csv_data = "ID,Name,Email,Role,Salary,Centers,Status\n";
            foreach ($staff as $s) {
                $csv_data .= "{$s['id']},\"{$s['name']}\",\"{$s['email']}\",\"{$s['role']}\",{$s['salary']},\"{$s['center_names']}\",\"{$s['status']}\"\n";
            }
            $manual_csv = true;
            $filename = 'staff.csv';

        } elseif ($type === 'revenue') {
            $data = $this->Analytics_model->get_revenue_summary();
            $csv_data = "Center,Week,Month,Year,All-Time\n";
            foreach ($data as $r) {
                $csv_data .= "\"{$r['center_name']}\",{$r['week']},{$r['month']},{$r['year']},{$r['alltime']}\n";
            }
            $manual_csv = true;
            $filename = 'revenue.csv';

        } elseif ($type === 'expenses') {
            $query = $this->db->select('e.id, v.venue_name as center_name, e.title, e.date, e.amount, e.category')
                ->from('expenses e')
                ->join('venues v', 'v.id = e.center_id', 'left')
                ->order_by('e.date', 'DESC')
                ->get();
            $filename = 'expenses.csv';

        } elseif ($type === 'students') {
            $query = $this->db->query("
                SELECT m.id, m.name, m.email, m.phone, v.venue_name, mp.membership_name as plan_name,
                       CASE WHEN ms.plan_end_date >= CURDATE() THEN 'Active' ELSE 'Expired' END as status
                FROM members m
                LEFT JOIN member_subscription ms ON ms.member_id = m.id
                LEFT JOIN membership_plans mp ON mp.id = ms.plan_id
                LEFT JOIN venues v ON v.id = ms.venue_id
                GROUP BY m.id
                ORDER BY m.id DESC
            ");
            $filename = 'students.csv';

        } elseif ($type === 'attendance') {
            $query = $this->db->query("
                SELECT a.id, s.name as staff_name, s.role, a.date,
                       CASE WHEN a.present = 1 THEN 'Present' ELSE 'Absent' END as status,
                       a.check_in_time, a.check_out_time, a.worked_minutes, a.notes
                FROM attendance a
                LEFT JOIN staff s ON s.id = a.staff_id
                ORDER BY a.date DESC
            ");
            $filename = 'attendance.csv';

        } elseif ($type === 'leaves') {
            $query = $this->db->select('l.id, l.applicant_name, l.role, l.leave_type, l.from_date, l.to_date, l.reason, v.venue_name as center_name, l.status')
                ->from('leaves l')
                ->join('venues v', 'v.id = l.center_id', 'left')
                ->order_by('l.created_at', 'DESC')
                ->get();
            $filename = 'leaves.csv';

        } elseif ($type === 'student_attendance') {
            // NEW: Export Student Attendance CSV
            $query = $this->db->query("
                SELECT a.id, m.name as student_name, v.venue_name as center_name, a.date,
                       CASE WHEN a.present = 1 THEN 'Present' ELSE 'Absent' END as status,
                       a.check_in_time, a.check_out_time, a.notes
                FROM attendance_records a
                LEFT JOIN members m ON m.id = a.member_id
                LEFT JOIN venues v ON v.id = a.center_id
                ORDER BY a.date DESC
            ");
            $filename = 'student_attendance.csv';
        }

        if ($manual_csv) {
            force_download($filename, $csv_data);
        } elseif ($query) {
            $csv = $this->dbutil->csv_from_result($query);
            force_download($filename, $csv);
        } else {
            show_error('Invalid export type', 400);
        }
    }
}