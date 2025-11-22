<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stud_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Stud_model', 'stud');
        // keep constructor clean so index() returns HTML properly
    }

    /**
     * Landing view for student attendance (web page).
     */
    public function index() {
        $data['venues'] = $this->stud->get_centers();
        $data['staff_list'] = $this->stud->get_students(null);
        $this->load->view('superadmin/stud_attendance', $data);
    }

    /**
     * POST: date=YYYY-MM-DD (& center_id optional)
     * Returns JSON: { status: true, data: { member_id: { present, check_in_time, check_out_time, notes }, ... }, csrfHash: '...' }
     */
    public function get_by_date() {
        // ensure JSON response header only for this AJAX endpoint
        $this->output->set_content_type('application/json');

        $date = $this->input->post('date', true);
        $center_id = $this->input->post('center_id', true);

        if (!$date) {
            $payload = ['status' => false, 'message' => 'Missing date', 'csrfHash' => $this->security->get_csrf_hash()];
            $this->output->set_output(json_encode($payload)); return;
        }

        $center_id = ($center_id !== null && $center_id !== '') ? intval($center_id) : null;

        $data = $this->stud->get_attendance_by_date($date, $center_id);

        $payload = ['status' => true, 'data' => $data, 'csrfHash' => $this->security->get_csrf_hash()];
        $this->output->set_output(json_encode($payload));
    }

    /**
     * POST single row OR batch.
     * Single params: staff_id OR member_id, date, present, check_in_time, check_out_time, center_id
     * Optional batch param (JSON): batch=[{member_id, date, present, check_in_time, check_out_time, center_id}, ...]
     *
     * Returns JSON: { status: true, id: <last_inserted_or_updated_id> | ids: [...], csrfHash: '...' }
     */
    public function save() {
        $this->output->set_content_type('application/json');

        // Allow batch save: POST 'batch' should be a JSON string or sent as application/json body.
        $batchRaw = $this->input->post('batch', true);
        if (!$batchRaw) {
            // Also support raw JSON body (useful if client posts JSON)
            $rawBody = trim(file_get_contents('php://input'));
            if ($rawBody) {
                $jsonBody = json_decode($rawBody, true);
                if (json_last_error() === JSON_ERROR_NONE && isset($jsonBody['batch'])) {
                    $batchRaw = json_encode($jsonBody['batch']);
                }
            }
        }

        if ($batchRaw) {
            $batch = is_string($batchRaw) ? json_decode($batchRaw, true) : $batchRaw;
            if (!is_array($batch)) {
                $this->output->set_output(json_encode(['status'=>false,'message'=>'Invalid batch payload','csrfHash'=>$this->security->get_csrf_hash()]));
                return;
            }

            $ids = [];
            foreach ($batch as $row) {
                // normalize fields (fall back to keys used by single save)
                $center_id = isset($row['center_id']) ? intval($row['center_id']) : (isset($row['venue_id']) ? intval($row['venue_id']) : null);
                $member_id = isset($row['member_id']) ? intval($row['member_id']) : (isset($row['staff_id']) ? intval($row['staff_id']) : null);
                $date = isset($row['date']) ? $row['date'] : null;
                $present = isset($row['present']) ? (int)$row['present'] : 0;
                $ci = isset($row['check_in_time']) ? $row['check_in_time'] : (isset($row['checkin']) ? $row['checkin'] : null);
                $co = isset($row['check_out_time']) ? $row['check_out_time'] : (isset($row['checkout']) ? $row['checkout'] : null);
                $notes = isset($row['notes']) ? $row['notes'] : '';

                if (!$member_id || !$date || !$center_id) {
                    // skip invalid rows
                    continue;
                }

                $payload = [
                    'center_id' => $center_id,
                    'member_id' => $member_id,
                    'date' => $date,
                    'present' => $present ? 1 : 0,
                    'check_in_time' => $this->_to_sql_time($ci),
                    'check_out_time' => $this->_to_sql_time($co),
                    'notes' => $notes
                ];

                $res = $this->stud->save_attendance_row($payload);
                if ($res) $ids[] = $res;
            }

            $this->output->set_output(json_encode(['status' => true, 'ids' => $ids, 'count' => count($ids), 'csrfHash' => $this->security->get_csrf_hash()]));
            return;
        }

        // Single-row save
        $member_id = $this->input->post('staff_id', true) ?: $this->input->post('member_id', true);
        $date = $this->input->post('date', true);
        $present = $this->input->post('present', true);
        $checkin = trim($this->input->post('check_in_time', true));
        $checkout = trim($this->input->post('check_out_time', true));
        $notes = $this->input->post('notes', true);
        $center_id = $this->input->post('center_id', true);

        if (!$member_id || !$date || !$center_id) {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Missing member_id/date/center_id', 'csrfHash' => $this->security->get_csrf_hash()]));
            return;
        }

        $center_id = intval($center_id);
        $member_id = intval($member_id);
        $present = $present ? 1 : 0;

        $payload = [
            'center_id' => $center_id,
            'member_id' => $member_id,
            'date' => $date,
            'present' => $present,
            'check_in_time' => $this->_to_sql_time($checkin),
            'check_out_time' => $this->_to_sql_time($checkout),
            'notes' => $notes ?: ''
        ];

        $res = $this->stud->save_attendance_row($payload);
        if ($res) {
            $this->output->set_output(json_encode(['status' => true, 'id' => $res, 'csrfHash' => $this->security->get_csrf_hash()]));
        } else {
            $this->output->set_output(json_encode(['status' => false, 'message' => 'Could not save attendance', 'csrfHash' => $this->security->get_csrf_hash()]));
        }
    }

    /**
     * Convert various human time formats into SQL H:i:s (or null).
     * Accepts: "07:05 PM", "19:05", "19:05:23" etc.
     */
    private function _to_sql_time($t) {
        if (!$t) return null;
        $t = trim($t);
        if ($t === '' || $t === '—') return null;

        // Try multiple formats
        $formats = ['g:i A','h:i A','G:i','H:i:s','H:i'];
        foreach ($formats as $fmt) {
            $dt = DateTime::createFromFormat($fmt, $t);
            if ($dt !== false) {
                return $dt->format('H:i:s');
            }
        }

        // As a last resort, try strtotime
        $ts = strtotime($t);
        if ($ts !== false) {
            return date('H:i:s', $ts);
        }

        return null;
    }
}