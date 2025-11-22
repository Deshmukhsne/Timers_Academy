<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // === VENUE KPIs ===
    public function get_total_venues() { return (int) $this->db->count_all('venues'); }
    public function get_total_courts() { return (int) $this->db->count_all('venue_courts'); }
    public function get_total_facilities() { return (int) $this->db->count_all('venue_facilities'); }
    public function get_total_slots() { return (int) $this->db->count_all('venue_slots'); }
    public function get_total_plans() { return (int) $this->db->count_all('membership_plans'); }

    // === STAFF KPIs ===
    public function get_total_staff() { return (int) $this->db->count_all('staff'); }
    public function get_active_staff() { return (int) $this->db->where('active', 1)->count_all_results('staff'); }

    // === CHART DATA ===
    public function get_facility_types() {
        return $this->db->select('facility_type as type, COUNT(*) as count')
            ->from('venue_facilities')->group_by('facility_type')->get()->result_array();
    }

    public function get_court_types() {
        return $this->db->select('court_type as type, COUNT(*) as count')
            ->from('venue_courts')->group_by('court_type')->get()->result_array();
    }

    public function get_staff_roles() {
        return $this->db->select('role, COUNT(*) as count')
            ->from('staff')->group_by('role')->get()->result_array();
    }

    // === FINANCE DATA ===
    public function get_revenue_summary() {
        $sql = "
            SELECT
                v.id AS center_id,
                v.venue_name AS center_name,
                COALESCE(SUM(mp.total_amount), 0) AS alltime,
                COALESCE(SUM(CASE WHEN YEARWEEK(mp.created_at,1) = YEARWEEK(CURDATE(),1) THEN mp.total_amount ELSE 0 END), 0) AS week,
                COALESCE(SUM(CASE WHEN YEAR(mp.created_at) = YEAR(CURDATE()) AND MONTH(mp.created_at) = MONTH(CURDATE()) THEN mp.total_amount ELSE 0 END), 0) AS month,
                COALESCE(SUM(CASE WHEN YEAR(mp.created_at) = YEAR(CURDATE()) THEN mp.total_amount ELSE 0 END), 0) AS year
            FROM venues v
            LEFT JOIN member_subscription ms ON ms.venue_id = v.id
            LEFT JOIN member_payments mp ON mp.member_id = ms.member_id
            GROUP BY v.id, v.venue_name
            ORDER BY alltime DESC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_expense_categories() {
        return $this->db->select('category, SUM(amount) as total')
            ->from('expenses')->group_by('category')->get()->result_array();
    }

    // === TABLE DATA ===
    public function get_venue_details($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        return $this->db->select('v.id, v.venue_name, v.location,
                           (SELECT COUNT(*) FROM venue_courts vc WHERE vc.venue_id = v.id) as courts_count,
                           (SELECT COUNT(*) FROM venue_facilities vf WHERE vf.venue_id = v.id) as facilities_count,
                           (SELECT COUNT(*) FROM venue_slots vs WHERE vs.venue_id = v.id) as slots_count,
                           (SELECT COUNT(*) FROM membership_plans mp WHERE mp.venue_id = v.id) as plans_count', false)
            ->from('venues v')->limit($per_page, $offset)->get()->result_array();
    }

    public function count_venues() { return (int) $this->db->count_all('venues'); }

    public function get_staff_details($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        $results = $this->db->select('s.id, s.name, s.email, s.role, s.salary, s.centers, s.active,
                                      CASE WHEN s.active = 1 THEN "Active" ELSE "Inactive" END as status', false)
            ->from('staff s')->limit($per_page, $offset)->get()->result_array();

        foreach ($results as &$row) {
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
        return $results;
    }

    public function count_staff() { return (int) $this->db->count_all('staff'); }

    public function get_revenue_details($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        $data = $this->get_revenue_summary();
        return array_slice($data, $offset, $per_page);
    }

    public function count_revenue() { return count($this->get_revenue_summary()); }

    public function get_expenses($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        return $this->db->select('e.*, v.venue_name as center_name')
            ->from('expenses e')
            ->join('venues v', 'v.id = e.center_id', 'left')
            ->order_by('e.date', 'DESC')
            ->limit($per_page, $offset)
            ->get()->result_array();
    }

    public function count_expenses() { return (int) $this->db->count_all('expenses'); }

    // === STUDENTS ===
    public function get_students($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        $sql = "
            SELECT 
                m.id, m.name, m.email, m.phone, v.venue_name, mp.membership_name as plan_name,
                ms.plan_end_date,
                CASE WHEN ms.plan_end_date >= CURDATE() THEN 1 ELSE 0 END as active,
                CASE WHEN ms.plan_end_date >= CURDATE() THEN 'Active' ELSE 'Expired' END as status
            FROM members m
            LEFT JOIN member_subscription ms ON ms.member_id = m.id
            LEFT JOIN membership_plans mp ON mp.id = ms.plan_id
            LEFT JOIN venues v ON v.id = ms.venue_id
            GROUP BY m.id
            ORDER BY m.id DESC
            LIMIT {$per_page} OFFSET {$offset}
        ";
        return $this->db->query($sql)->result_array();
    }

    public function count_students() { return (int) $this->db->count_all('members'); }

    public function get_student_stats() {
        $total = $this->db->count_all('members');
        $active = $this->db->select('COUNT(DISTINCT m.id) as count', false)
            ->from('members m')
            ->join('member_subscription ms', 'ms.member_id = m.id', 'left')
            ->where('ms.plan_end_date >=', date('Y-m-d'))
            ->get()->row('count');
        return ['total' => (int)$total, 'active' => (int)$active, 'expired' => (int)($total - $active)];
    }

    // === ATTENDANCE ===
    public function get_attendance_details($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        $sql = "
            SELECT 
                a.id, s.name as staff_name, s.role,
                a.date, a.check_in_time as check_in, a.check_out_time as check_out,
                a.worked_minutes as minutes, a.notes,
                CASE WHEN a.present = 1 THEN 'Present' ELSE 'Absent' END as status
            FROM attendance a
            LEFT JOIN staff s ON s.id = a.staff_id
            ORDER BY a.date DESC, a.id DESC
            LIMIT {$per_page} OFFSET {$offset}
        ";
        return $this->db->query($sql)->result_array();
    }

    public function count_attendance() { return (int) $this->db->count_all('attendance'); }

    public function get_attendance_by_month() {
        $sql = "
            SELECT 
                DATE_FORMAT(date, '%Y-%m') as month,
                SUM(CASE WHEN present = 1 THEN 1 ELSE 0 END) as present_count
            FROM attendance
            WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(date, '%Y-%m')
            ORDER BY month ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_attendance_by_staff() {
        $sql = "
            SELECT 
                s.name as staff_name,
                SUM(CASE WHEN a.present = 1 THEN 1 ELSE 0 END) as present_days
            FROM staff s
            LEFT JOIN attendance a ON a.staff_id = s.id
            WHERE s.active = 1
            GROUP BY s.id, s.name
            HAVING present_days > 0
            ORDER BY present_days DESC
            LIMIT 10
        ";
        return $this->db->query($sql)->result_array();
    }

    // === LEAVE ANALYTICS ===
    public function get_total_leaves() { 
        return (int) $this->db->count_all('leaves'); 
    }

    public function get_pending_leaves() { 
        return (int) $this->db->where('status', 'pending')->count_all_results('leaves'); 
    }

    public function get_approved_leaves() { 
        return (int) $this->db->where('status', 'approved')->count_all_results('leaves'); 
    }

    public function get_rejected_leaves() { 
        return (int) $this->db->where('status', 'rejected')->count_all_results('leaves'); 
    }

    public function get_leave_by_status() {
        return $this->db->select('status, COUNT(*) as count')
            ->from('leaves')
            ->group_by('status')
            ->get()->result_array();
    }

    public function get_leave_by_type() {
        return $this->db->select('leave_type, COUNT(*) as count')
            ->from('leaves')
            ->group_by('leave_type')
            ->order_by('count', 'DESC')
            ->get()->result_array();
    }

    public function get_leave_by_role() {
        return $this->db->select('role, COUNT(*) as count')
            ->from('leaves')
            ->group_by('role')
            ->get()->result_array();
    }

    public function get_leave_by_month() {
        $sql = "
            SELECT 
                DATE_FORMAT(from_date, '%Y-%m') as month,
                COUNT(*) as count
            FROM leaves
            WHERE from_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(from_date, '%Y-%m')
            ORDER BY month ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_leave_by_center() {
        return $this->db->select('center_name, COUNT(*) as count')
            ->from('leaves')
            ->group_by('center_name')
            ->order_by('count', 'DESC')
            ->limit(10)
            ->get()->result_array();
    }

    public function get_leave_details($page = 1, $per_page = 10) {
        $offset = ($page - 1) * $per_page;
        return $this->db->select('id, applicant_name, role, leave_type, from_date, to_date, 
                                  reason, center_name, status, created_at')
            ->from('leaves')
            ->order_by('created_at', 'DESC')
            ->limit($per_page, $offset)
            ->get()->result_array();
    }

    public function count_leaves() { 
        return (int) $this->db->count_all('leaves'); 
    }

    public function get_slots_by_center() {
        return $this->db
            ->select('v.venue_name as center_name, COUNT(vs.id) as slot_count')
            ->from('venue_slots vs')
            ->join('venues v', 'vs.venue_id = v.id', 'left')
            ->group_by('v.id')
            ->get()
            ->result_array();
    }

    // === STUDENT ATTENDANCE (NEW) ===
    public function get_student_attendance_stats() {
        $total = $this->db->count_all('attendance_records');
        $present = $this->db->where('present', 1)->count_all_results('attendance_records');
        $absent = $total - $present;
        return ['total' => (int)$total, 'present' => (int)$present, 'absent' => (int)$absent];
    }

    public function get_student_attendance_by_month() {
        $sql = "
            SELECT 
                DATE_FORMAT(date, '%Y-%m') as month,
                SUM(CASE WHEN present = 1 THEN 1 ELSE 0 END) as present_count
            FROM attendance_records
            WHERE date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY DATE_FORMAT(date, '%Y-%m')
            ORDER BY month ASC
        ";
        return $this->db->query($sql)->result_array();
    }

    public function get_top_student_attendance() {
        $sql = "
            SELECT 
                m.name as student_name,
                SUM(CASE WHEN a.present = 1 THEN 1 ELSE 0 END) as present_days
            FROM members m
            LEFT JOIN attendance_records a ON a.member_id = m.id
            GROUP BY m.id, m.name
            HAVING present_days > 0
            ORDER BY present_days DESC
            LIMIT 10
        ";
        return $this->db->query($sql)->result_array();
    }

  public function get_student_attendance_records($page = 1, $per_page = 10, $search = '', $filters = []) {
    $offset = ($page - 1) * $per_page;

    $this->db->start_cache();
    $this->db->select('a.id, m.name as student_name, v.venue_name as center_name, a.date, 
                       CASE WHEN a.present = 1 THEN "Present" ELSE "Absent" END as status,
                       a.check_in_time as check_in, a.check_out_time as check_out, a.notes', false)
             ->from('attendance_records a')
             ->join('members m', 'm.id = a.member_id', 'left')
             ->join('venues v', 'v.id = a.center_id', 'left');

    if ($search) {
        $this->db->group_start();
        $this->db->like('m.name', $search);
        $this->db->or_like('a.date', $search);
        $this->db->or_like('v.venue_name', $search);
        $this->db->group_end();
    }

    if (!empty($filters['status'])) {
        $this->db->where('a.present', $filters['status'] === 'Present' ? 1 : 0);
    }

    $total = $this->db->count_all_results('', false);

    $this->db->stop_cache();
    $this->db->order_by('a.date', 'DESC')->limit($per_page, $offset);
    $records = $this->db->get()->result_array();
    $this->db->flush_cache();

    return ['records' => $records, 'total_records' => $total];
}

    public function count_student_attendance() {
        return (int) $this->db->count_all('attendance_records');
    }
}