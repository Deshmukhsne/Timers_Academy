<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stud_model extends CI_Model {
    protected $table = 'attendance_records';

    public function __construct(){
        parent::__construct();
    }

    /**
     * Get all centers (venues).
     */
    public function get_centers() {
        $q = $this->db->select('id, venue_name')->from('venues')->order_by('venue_name','ASC')->get();
        return $q->result_array();
    }

    /**
     * Get students. If $center_id provided try intuitive mapping:
     *  1) members with attendance history at that center
     *  2) fallback to members with group_id == center_id
     *  3) final fallback: all members
     *
     * This method DOES NOT change existing DB schema.
     */
    public function get_students($center_id = null) {
        $this->db->select('m.id, m.name, m.email, m.phone, m.group_id');
        $this->db->from('members m');

        if (!is_null($center_id) && $center_id !== '') {
            // 1) members who have attendance_records for that center
            $subq = $this->db->select('DISTINCT member_id')->from($this->table)
                       ->where('center_id', intval($center_id))->get_compiled_select();

            $this->db->where("m.id IN ($subq)", null, false)
                     ->order_by('m.name','ASC');
            $q = $this->db->get();
            $rows = $q->result_array();
            if (!empty($rows)) return $rows;

            // 2) fallback group_id == center_id
            $this->db->reset_query();
            $this->db->select('m.id, m.name, m.email, m.phone, m.group_id')
                     ->from('members m')
                     ->where('m.group_id', intval($center_id))
                     ->order_by('m.name','ASC');
            $q2 = $this->db->get();
            $rows2 = $q2->result_array();
            if (!empty($rows2)) return $rows2;

            // else fall through to return all members
        }

        $this->db->reset_query();
        $this->db->select('m.id, m.name, m.email, m.phone, m.group_id')->from('members m')->order_by('m.name','ASC');
        $q = $this->db->get();
        return $q->result_array();
    }

    /**
     * Get attendance by date, optionally for center.
     * Returns associative array keyed by member_id.
     */
    public function get_attendance_by_date($date, $center_id = null) {
        $this->db->select('member_id, present, check_in_time, check_out_time, notes');
        $this->db->from($this->table);
        $this->db->where('date', $date);
        if (!is_null($center_id) && $center_id !== '') {
            $this->db->where('center_id', intval($center_id));
        }
        $q = $this->db->get();
        $rows = [];
        foreach ($q->result_array() as $r) {
            $rows[$r['member_id']] = $r;
        }
        return $rows;
    }

    /**
     * Upsert a single attendance row.
     * Expects array keys: center_id, member_id, date, present (0/1), check_in_time (H:i:s|null), check_out_time, notes
     */
    public function save_attendance_row(array $data) {
        $center_id = isset($data['center_id']) ? intval($data['center_id']) : null;
        $member_id = isset($data['member_id']) ? intval($data['member_id']) : null;
        $date      = isset($data['date']) ? $data['date'] : null;
        if (!$member_id || !$date || !$center_id) return false;

        $present = isset($data['present']) ? (int)$data['present'] : 0;
        $ci = !empty($data['check_in_time']) ? $data['check_in_time'] : null;
        $co = !empty($data['check_out_time']) ? $data['check_out_time'] : null;
        $notes = isset($data['notes']) ? $data['notes'] : null;

        // check existing
        $this->db->where('member_id',$member_id)->where('date',$date)->where('center_id',$center_id);
        $q = $this->db->get($this->table);

        $now = date('Y-m-d H:i:s');
        if ($q->num_rows()>0) {
            $row = $q->row_array();
            $upd = [
                'present' => $present,
                'check_in_time' => $ci,
                'check_out_time' => $co,
                'notes' => $notes,
                'updated_at' => $now
            ];
            if ($this->session && $this->session->userdata('user_id')) $upd['updated_by'] = $this->session->userdata('user_id');
            $this->db->where('id',$row['id'])->update($this->table, $upd);
            return $row['id'];
        } else {
            $ins = [
                'center_id' => $center_id,
                'member_id' => $member_id,
                'date' => $date,
                'present' => $present,
                'check_in_time' => $ci,
                'check_out_time' => $co,
                'notes' => $notes,
                'created_at' => $now,
                'updated_at' => $now
            ];
            if ($this->session && $this->session->userdata('user_id')) $ins['created_by'] = $this->session->userdata('user_id');
            $this->db->insert($this->table, $ins);
            return $this->db->insert_id();
        }
    }
}