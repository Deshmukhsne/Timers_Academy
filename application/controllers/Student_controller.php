<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Student_model extends CI_Model
{
    /**
     * Schema mapping - edit these if your schema differs.
     */
    protected $ATT_STUDENT_FK = 'staff_id';      // change to 'student_id' if needed
    protected $ATT_DATE_COL    = 'date';
    protected $ATT_TIME_COL    = 'check_in_time';
    protected $ATT_PRESENT_COL = 'present';
    protected $ATT_CREATED_COL = 'check_in_at';

    // Primary table is 'members' in your migrated DB
    protected $STUDENTS_TABLE  = 'members';
    protected $ATT_TABLE       = 'attendance';
    protected $STAFF_TABLE     = 'staff';
    protected $BATCHES_TABLE   = 'batches';
    protected $CENTERS_TABLE   = 'center_details';

    public function __construct()
    {
        parent::__construct();
    }

    // ---------- Helpers ------------------------------------------------

    protected function table_exists_prefixed_or_plain($table)
    {
        return $this->db->table_exists($this->db->dbprefix($table)) || $this->db->table_exists($table);
    }

    protected function field_exists_in_table($field, $table)
    {
        // guard if table doesn't exist
        if (!$this->table_exists_prefixed_or_plain($table)) return false;
        return $this->db->field_exists($field, $this->db->dbprefix($table)) || $this->db->field_exists($field, $table);
    }

    // ---------- Basic fetchers ----------------------------------------

    public function get_all_students()
    {
        $query = $this->db->get($this->STUDENTS_TABLE);
        return $query->result_array();
    }

    public function get_student_by_id($id)
    {
        if (empty($id)) return null;

        $m = $this->STUDENTS_TABLE;
        $this->db->select("{$m}.*", false);
        $this->db->from($m);

        // attach batch info if possible
        if ($this->table_exists_prefixed_or_plain($this->BATCHES_TABLE)) {
            if ($this->field_exists_in_table('group_id', $m)) {
                $this->db->join($this->BATCHES_TABLE, "{$m}.group_id = {$this->BATCHES_TABLE}.id", 'left');
                $this->db->select("{$this->BATCHES_TABLE}.batch_name, {$this->BATCHES_TABLE}.category as batch_category, {$this->BATCHES_TABLE}.duration, {$this->BATCHES_TABLE}.end_date", false);
            } elseif ($this->field_exists_in_table('batch_id', $m)) {
                $this->db->join($this->BATCHES_TABLE, "{$m}.batch_id = {$this->BATCHES_TABLE}.id", 'left');
                $this->db->select("{$this->BATCHES_TABLE}.batch_name, {$this->BATCHES_TABLE}.category as batch_category, {$this->BATCHES_TABLE}.duration, {$this->BATCHES_TABLE}.end_date", false);
            }
        }

        if ($this->table_exists_prefixed_or_plain($this->CENTERS_TABLE) && $this->field_exists_in_table('center_id', $m)) {
            $this->db->join($this->CENTERS_TABLE, "{$m}.center_id = {$this->CENTERS_TABLE}.id", 'left');
            $this->db->select("{$this->CENTERS_TABLE}.name as center_name", false);
        }

        $this->db->where("{$m}.id", (int)$id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_students_by_center($center_id)
    {
        if (empty($center_id)) return [];
        if (!$this->field_exists_in_table('center_id', $this->STUDENTS_TABLE)) return [];
        $query = $this->db->get_where($this->STUDENTS_TABLE, ['center_id' => (int)$center_id]);
        return $query->result_array();
    }

    // ---------- Create / update ---------------------------------------

    public function add_student($data)
    {
        if (!empty($data['insert_into_members']) && $data['insert_into_members'] === true) {
            unset($data['insert_into_members']);
            $this->db->insert($this->STUDENTS_TABLE, $data);
            return $this->db->insert_id();
        }
        // fallback legacy insertion (keep if your app relies on it)
        $this->db->insert('student_attendencelink', $data);
        return $this->db->insert_id();
    }

    public function add_student_facility($data)
    {
        return $this->db->insert('student_facilities', $data);
    }

    // ---------- Counts & pagination ----------------------------------

    public function count_by_center($center_id)
    {
        if (empty($center_id)) return 0;
        if (!$this->field_exists_in_table('center_id', $this->STUDENTS_TABLE)) return 0;
        $this->db->where('center_id', (int)$center_id);
        return (int) $this->db->count_all_results($this->STUDENTS_TABLE);
    }

    public function get_students_by_center_paginated($center_id, $limit = 10, $offset = 0, $search = null)
    {
        if (empty($center_id)) return [];
        if (!$this->field_exists_in_table('center_id', $this->STUDENTS_TABLE)) return [];

        $this->db->from($this->STUDENTS_TABLE);
        $this->db->where('center_id', (int)$center_id);

        if (!empty($search)) {
            $s = trim($search);
            $this->db->group_start();
            $this->db->like('name', $s);
            if ($this->field_exists_in_table('phone', $this->STUDENTS_TABLE)) {
                $this->db->or_like('phone', $s);
            } else {
                $this->db->or_like('contact', $s);
            }
            $this->db->group_end();
        }

        if ($this->field_exists_in_table('created_at', $this->STUDENTS_TABLE)) {
            $this->db->order_by('created_at', 'DESC');
        } else {
            $this->db->order_by('id', 'DESC');
        }

        if ((int)$limit > 0) $this->db->limit((int)$limit, (int)$offset);
        $query = $this->db->get();
        return $query->result();
    }

    public function count_students_by_center($center_id, $search = null)
    {
        if (empty($center_id)) return 0;
        if (!$this->field_exists_in_table('center_id', $this->STUDENTS_TABLE)) return 0;

        $this->db->from($this->STUDENTS_TABLE);
        $this->db->where('center_id', (int)$center_id);

        if (!empty($search)) {
            $s = trim($search);
            $this->db->group_start();
            $this->db->like('name', $s);
            if ($this->field_exists_in_table('phone', $this->STUDENTS_TABLE)) {
                $this->db->or_like('phone', $s);
            } else {
                $this->db->or_like('contact', $s);
            }
            $this->db->group_end();
        }

        return (int) $this->db->count_all_results();
    }

    // ---------- History / batch ---------------------------------------

    public function get_student_by_id_history($id)
    {
        if (empty($id)) return [];
        $query = $this->db->get_where('student_addmission_history', ['student_id' => (int)$id]);
        return $query->result_array();
    }

    public function get_student_by_id_batch($id)
    {
        if (empty($id)) return [];

        $m = $this->STUDENTS_TABLE;
        $b = $this->BATCHES_TABLE;
        $c = $this->CENTERS_TABLE;
        $st = $this->STAFF_TABLE;

        $select = "m.*";
        if ($this->table_exists_prefixed_or_plain($b)) {
            $select .= ", b.id as batch_id, b.batch_name, b.batch_level, b.start_time, b.end_time, b.start_date, b.end_date, b.duration, b.category as batch_category";
        }
        if ($this->table_exists_prefixed_or_plain($c) && $this->field_exists_in_table('center_id', $m)) {
            $select .= ", c.id as center_id, c.name as center_name, c.center_number, c.address, c.rent_amount, c.rent_paid_date, c.center_timing_from, c.center_timing_to";
        }
        if ($this->table_exists_prefixed_or_plain($st) && $this->field_exists_in_table('coach', $m)) {
            $select .= ", st.name as coach_name";
        }

        $this->db->select($select, false);
        $this->db->from($m . ' m');

        if ($this->table_exists_prefixed_or_plain($b)) {
            if ($this->field_exists_in_table('group_id', $m)) {
                $this->db->join($b . ' b', "b.id = m.group_id", 'left');
            } elseif ($this->field_exists_in_table('batch_id', $m)) {
                $this->db->join($b . ' b', "b.id = m.batch_id", 'left');
            }
        }

        if ($this->table_exists_prefixed_or_plain($c) && $this->field_exists_in_table('center_id', $m)) {
            $this->db->join($c . ' c', "c.id = m.center_id", 'left');
        }

        if ($this->table_exists_prefixed_or_plain($st) && $this->field_exists_in_table('coach', $m)) {
            $this->db->join($st . ' st', "st.id = m.coach", 'left');
        }

        $this->db->where("m.id", (int)$id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_student_by_id_history_batch($id)
    {
        if (empty($id)) return [];

        $this->db->select("
            sah.history_id as admission_history_id,
            sah.student_id,
            sah.center_id,
            sah.batch_id,
            sah.coach,
            c.id as center_id,
            c.name as center_name,
            b.id as batch_id,
            b.batch_name,
            b.batch_level,
            b.start_time,
            b.end_time,
            b.start_date,
            b.end_date,
            b.duration,
            b.category
        ", false);

        $this->db->from("student_addmission_history sah");
        if ($this->table_exists_prefixed_or_plain($this->CENTERS_TABLE)) {
            $this->db->join($this->CENTERS_TABLE . " c", "c.id = sah.center_id", "left");
        }
        if ($this->table_exists_prefixed_or_plain($this->BATCHES_TABLE)) {
            $this->db->join($this->BATCHES_TABLE . " b", "b.id = sah.batch_id", "left");
        }
        $this->db->where("sah.student_id", (int)$id);

        $query = $this->db->get();
        return $query->result_array();
    }

    // ---------- Attendance --------------------------------------------

    public function get_student_attendace($student_id)
    {
        if (empty($student_id)) return [];

        $attFk = $this->ATT_STUDENT_FK;
        $dateCol = $this->ATT_DATE_COL;
        $timeCol = $this->ATT_TIME_COL;
        $presentCol = $this->ATT_PRESENT_COL;
        $createdCol = $this->ATT_CREATED_COL;

        $this->db->reset_query();
        $this->db->select("
            DATE_FORMAT({$dateCol}, '%M %Y') as month_year,
            id,
            {$attFk} AS student_id,
            {$dateCol} AS date,
            {$timeCol} AS time,
            {$presentCol} AS status,
            COALESCE({$createdCol}, created_at) AS created_at
        ", false);
        $this->db->from($this->ATT_TABLE);
        $this->db->where($attFk, $student_id);
        $this->db->order_by($dateCol, 'ASC');

        $query = $this->db->get();
        if ($query === false) {
            log_message('error', 'Student_model::get_student_attendace DB error: ' . print_r($this->db->error(), true));
            return [];
        }

        $result = $query->result_array();
        foreach ($result as &$row) {
            if (isset($row['status'])) {
                $row['status'] = ($row['status'] == 1 || strtolower((string)$row['status']) === '1') ? 'present' : 'absent';
            } else {
                $row['status'] = 'absent';
            }
            if (empty($row['time']) && !empty($row['created_at'])) {
                $row['time'] = date('H:i', strtotime($row['created_at']));
            }
        }
        unset($row);

        $attendance_by_month = [];
        foreach ($result as $row) {
            $attendance_by_month[$row['month_year']][] = $row;
        }
        return $attendance_by_month;
    }

    public function get_overrall_attendance_of_std($student_id)
    {
        if (empty($student_id)) return null;

        $this->db->select('joining_date');
        $this->db->where('id', (int)$student_id);
        $student = $this->db->get($this->STUDENTS_TABLE)->row();

        if (!$student) return null;

        $joining_date = $student->joining_date;
        $today = date('Y-m-d');

        $total_days_row = $this->db->query("SELECT DATEDIFF(?, ?) + 1 AS total_days", [$today, $joining_date])->row();
        $total_days = $total_days_row ? (int)$total_days_row->total_days : 0;

        $attFk = $this->ATT_STUDENT_FK;
        $present_count = $this->db->where($attFk, (int)$student_id)
            ->where($this->ATT_DATE_COL . ' >=', $joining_date)
            ->where($this->ATT_DATE_COL . ' <=', $today)
            ->where($this->ATT_PRESENT_COL, 1)
            ->count_all_results($this->ATT_TABLE);

        $attendance_percentage = 0;
        if ($total_days > 0) {
            $attendance_percentage = ($present_count / $total_days) * 100;
        }

        return [
            'student_id' => (int)$student_id,
            'joining_date' => $joining_date,
            'total_days' => $total_days,
            'present_days' => (int)$present_count,
            'attendance_percentage' => round($attendance_percentage, 2)
        ];
    }

    // ---------- Primary listing used by your Students view --------------

    /**
     * get_students - returns members with batch & center info (array of arrays)
     * Guarantees keys used by the view without referencing missing aliases.
     * Also aggregates member_payments and member_facilities into the returned rows:
     *  - total_fees, paid_amount, remaining_fees (from member_payments aggregated)
     *  - facility_rent (sum of member_facilities.rent)
     */
    public function get_students()
    {
        $m = $this->STUDENTS_TABLE;
        $b = $this->BATCHES_TABLE;
        $c = $this->CENTERS_TABLE;

        // Ensure primary table exists in DB (respecting prefix)
        if (!$this->table_exists_prefixed_or_plain($m)) {
            log_message('error', "Student_model::get_students - primary table '{$m}' not found for DB '{$this->db->database}'");
            return [];
        }

        // Build SELECT parts defensively
        $select_parts = ["m.*"];

        // batches
        $join_batches = false;
        if ($this->table_exists_prefixed_or_plain($b)) {
            $join_batches = $this->field_exists_in_table('group_id', $m) || $this->field_exists_in_table('batch_id', $m);
            if ($join_batches) {
                $select_parts[] = "COALESCE(b.batch_name, '') AS batch_name";
                $select_parts[] = "COALESCE(b.category, '') AS category";
                $select_parts[] = "COALESCE(b.batch_level, '') AS batch_level";
            } else {
                $select_parts[] = "'' AS batch_name";
                $select_parts[] = "'' AS category";
                $select_parts[] = "'' AS batch_level";
            }
        } else {
            $select_parts[] = "'' AS batch_name";
            $select_parts[] = "'' AS category";
            $select_parts[] = "'' AS batch_level";
        }

        // student_progress_category
        if ($this->field_exists_in_table('student_progress_category', $m)) {
            $select_parts[] = "m.student_progress_category";
        } else {
            $select_parts[] = "'' AS student_progress_category";
        }

        // payments/facilities placeholder fields (will be provided by subqueries)
        $select_parts[] = "COALESCE(mp.total_fees, 0) AS total_fees";
        $select_parts[] = "COALESCE(mp.paid_amount, 0) AS paid_amount";
        $select_parts[] = "COALESCE(mp.remaining_fees, COALESCE(mp.total_fees,0) - COALESCE(mp.paid_amount,0)) AS remaining_fees";
        $select_parts[] = "COALESCE(mf.facility_rent, 0) AS facility_rent";

        // status fallback
        if ($this->field_exists_in_table('status', $m)) {
            $select_parts[] = "m.status";
        } else {
            $select_parts[] = "'Active' AS status";
        }

        // center_name
        $join_centers = false;
        if ($this->table_exists_prefixed_or_plain($c) && $this->field_exists_in_table('center_id', $m)) {
            $join_centers = true;
            $select_parts[] = "COALESCE(c.name, '') AS center_name";
        } else {
            $select_parts[] = "'' AS center_name";
        }

        $select_sql = implode(", ", $select_parts);

        // build aggregated subqueries (literal table names)
        $payments_sub_sql = "(
            SELECT member_id,
                   SUM(COALESCE(total_fees,0)) AS total_fees,
                   SUM(COALESCE(fees_paid,0)) AS paid_amount,
                   SUM(COALESCE(remaining_fees,0)) AS remaining_fees
            FROM member_payments
            GROUP BY member_id
        ) AS mp";

        $fac_sub_sql = "(
            SELECT member_id,
                   SUM(COALESCE(rent,0)) AS facility_rent
            FROM member_facilities
            GROUP BY member_id
        ) AS mf";

        // assemble main SQL (use LEFT JOIN (...) ON ... to avoid CI join escaping issues)
        $sql = "SELECT {$select_sql} FROM `{$m}` AS `m` \n";
        // join payments
        $sql .= "LEFT JOIN {$payments_sub_sql} ON mp.member_id = m.id \n";
        // join facilities
        $sql .= "LEFT JOIN {$fac_sub_sql} ON mf.member_id = m.id \n";

        // join batches only if required and FK exists
        if ($join_batches) {
            if ($this->field_exists_in_table('group_id', $m)) {
                $sql .= "LEFT JOIN `{$b}` AS `b` ON m.group_id = b.id \n";
            } elseif ($this->field_exists_in_table('batch_id', $m)) {
                $sql .= "LEFT JOIN `{$b}` AS `b` ON m.batch_id = b.id \n";
            }
        }

        // join centers if available
        if ($join_centers) {
            $sql .= "LEFT JOIN `{$c}` AS `c` ON m.center_id = c.id \n";
        }

        // final ordering (optional)
        $sql .= "ORDER BY m.id DESC";

        $query = $this->db->query($sql);
        if ($query === false) {
            log_message('error', 'Student_model::get_students raw SQL error: ' . print_r($this->db->error(), true));
            return [];
        }

        return $query->result_array();
    }

    public function get_studentsbycenter($center_id)
    {
        if (empty($center_id)) return [];
        if (!$this->field_exists_in_table('center_id', $this->STUDENTS_TABLE)) return [];

        $m = $this->STUDENTS_TABLE;
        $b = $this->BATCHES_TABLE;
        $c = $this->CENTERS_TABLE;

        // aggregated subqueries
        $payments_sub_sql = "(
            SELECT member_id,
                   SUM(COALESCE(total_fees,0)) AS total_fees,
                   SUM(COALESCE(fees_paid,0)) AS paid_amount,
                   SUM(COALESCE(remaining_fees,0)) AS remaining_fees
            FROM member_payments
            GROUP BY member_id
        ) AS mp";

        $fac_sub_sql = "(
            SELECT member_id,
                   SUM(COALESCE(rent,0)) AS facility_rent
            FROM member_facilities
            GROUP BY member_id
        ) AS mf";

        $select = "m.*,
                   COALESCE(mp.total_fees,0) AS total_fees,
                   COALESCE(mp.paid_amount,0) AS paid_amount,
                   COALESCE(mp.remaining_fees, COALESCE(mp.total_fees,0) - COALESCE(mp.paid_amount,0)) AS remaining_fees,
                   COALESCE(mf.facility_rent,0) AS facility_rent";

        if ($this->table_exists_prefixed_or_plain($b)) {
            $select .= ", COALESCE(b.batch_name,'') AS batch_name, COALESCE(b.category,'') AS category, COALESCE(b.batch_level,'') AS batch_level";
        } else {
            $select .= ", '' AS batch_name, '' AS category, '' AS batch_level";
        }

        if ($this->table_exists_prefixed_or_plain($c)) {
            $select .= ", COALESCE(c.name,'') AS center_name";
        } else {
            $select .= ", '' AS center_name";
        }

        $sql = "SELECT {$select} FROM `{$m}` AS `m` \n";
        $sql .= "LEFT JOIN {$payments_sub_sql} ON mp.member_id = m.id \n";
        $sql .= "LEFT JOIN {$fac_sub_sql} ON mf.member_id = m.id \n";

        if ($this->table_exists_prefixed_or_plain($b)) {
            if ($this->field_exists_in_table('group_id', $m)) {
                $sql .= "LEFT JOIN `{$b}` AS `b` ON m.group_id = b.id \n";
            } elseif ($this->field_exists_in_table('batch_id', $m)) {
                $sql .= "LEFT JOIN `{$b}` AS `b` ON m.batch_id = b.id \n";
            }
        }

        if ($this->table_exists_prefixed_or_plain($c) && $this->field_exists_in_table('center_id', $m)) {
            $sql .= "LEFT JOIN `{$c}` AS `c` ON m.center_id = c.id \n";
        }

        $sql .= "WHERE m.center_id = " . (int)$center_id . " \n";
        $sql .= "ORDER BY m.id DESC";

        $query = $this->db->query($sql);
        if ($query === false) {
            log_message('error', 'Student_model::get_studentsbycenter raw SQL error: ' . print_r($this->db->error(), true));
            return [];
        }

        return $query->result_array();
    }

    // ---------- Activation & misc -----------------------------------

    public function activate_students_for_today()
    {
        if (!$this->field_exists_in_table('joining_date', $this->STUDENTS_TABLE) || !$this->field_exists_in_table('status', $this->STUDENTS_TABLE)) {
            log_message('error', 'activate_students_for_today: required columns not present in members table');
            return 0;
        }

        $today = date('Y-m-d');

        $this->db->where('joining_date', $today);
        $this->db->where('status !=', 'Active');
        $this->db->update($this->STUDENTS_TABLE, ['status' => 'Active']);

        log_message('debug', "Activation Query: " . $this->db->last_query());

        $affected = $this->db->affected_rows();
        log_message('debug', "Activation affected rows: $affected");

        $db_error = $this->db->error();
        if (!empty($db_error['code'])) {
            log_message('error', "DB error activating students: ({$db_error['code']}) {$db_error['message']}");
        }

        return $affected;
    }

    public function get_coordinator()
    {
        return $this->db->get('coordinator')->row_array();
    }

    public function get_last_attendace($student_id)
    {
        if (empty($student_id)) return null;

        $attFk = $this->ATT_STUDENT_FK;
        $dateCol = $this->ATT_DATE_COL;
        $timeCol = $this->ATT_TIME_COL;
        $createdCol = $this->ATT_CREATED_COL;

        $this->db->select("{$dateCol} as date, {$timeCol} as time, {$this->ATT_PRESENT_COL} as status, COALESCE({$createdCol}, created_at) as created_at", false);
        $this->db->from($this->ATT_TABLE);
        $this->db->where($attFk, (int)$student_id);
        $this->db->order_by($dateCol, 'DESC');
        $this->db->order_by($timeCol, 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();

        if ($query && $query->num_rows() > 0) {
            $row = $query->row_array();
            $row['status'] = (isset($row['status']) && ($row['status'] == 1 || strtolower((string)$row['status']) === '1')) ? 'present' : 'absent';
            if (empty($row['time']) && !empty($row['created_at'])) {
                $row['time'] = date('H:i', strtotime($row['created_at']));
            }
            return $row;
        }

        return null;
    }

    // OPTIONAL: helper to fetch aggregated payments for a single member
    public function get_member_payments_agg($member_id)
    {
        if (empty($member_id)) return ['total_fees' => 0, 'paid_amount' => 0, 'remaining_fees' => 0];
        $sql = "SELECT
                    COALESCE(SUM(COALESCE(total_fees,0)),0) AS total_fees,
                    COALESCE(SUM(COALESCE(fees_paid,0)),0) AS paid_amount,
                    COALESCE(SUM(COALESCE(remaining_fees,0)),0) AS remaining_fees
                FROM member_payments
                WHERE member_id = " . (int)$member_id;
        $q = $this->db->query($sql);
        return $q ? $q->row_array() : ['total_fees' => 0, 'paid_amount' => 0, 'remaining_fees' => 0];
    }
    public function student_details($id = 0)
{
    $id = (int)$id;
    if ($id <= 0) {
        show_error('Student ID missing', 404);
        return;
    }

    $this->load->model('Student_model');

    $student = $this->Student_model->get_student_detail($id);
    if (empty($student)) {
        show_error('Student not found', 404);
        return;
    }

    // For compatibility with existing views, ensure keys exist
    $data['student'] = $student;

    // load the detail view (keeps same view filename you showed)
    $this->load->view('superadmin/Student_detail', $data);
}
}