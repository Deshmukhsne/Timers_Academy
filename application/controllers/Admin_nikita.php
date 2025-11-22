<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    private $venue_id = null;
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Leave_model');
        $this->load->library('session');
        $this->load->helper('url');
        $this->load->model('Student_model');
        $this->load->model('Notifications_model');
        $this->load->model('Permission_model'); // ← ADD THIS

        // Block access if not logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
        $venue_id = $this->session->userdata('center_id');
    }

    /* --------------------------------------------------------------
       DASHBOARD – MERGED & FIXED
       -------------------------------------------------------------- */
    public function Dashboard()
    {
        // 1. Get venue_id from session (set during login)
        $venue_id = $this->session->userdata('venue_id');

        if (!$venue_id) {
            // Fallback: try center_id (your old key)
            $venue_id = $this->session->userdata('center_id');
        }

        if (!$venue_id) {
            redirect('auth/login');
            return;
        }

        // 2. Load permissions for this venue
        

        // 3. Optional: venue name for welcome message
        $venue = $this->db->select('venue_name', 'id')->get_where('venues', ['id' => $venue_id])->row();
        $data['venue_name'] = $venue ? $venue->venue_name : 'Venue';
        $data['venue_id'] = $venue_id;


        $this->load->view('admin/Dashboard',  array_merge($data, $this->getPermissions($venue_id)));
    }

    private function getPermissions($venue_id){
$perms   = $this->Permission_model->get_permissions_for_venue($venue_id);
        $allowed = array_column($perms, 'module');

        $data['can_admission']     = in_array('admission', $allowed);
        $data['can_students']      = in_array('students', $allowed);
        $data['can_events']        = in_array('events', $allowed);
        $data['can_leave']         = in_array('leave', $allowed);
        $data['can_expenses']      = in_array('expenses', $allowed);
        // $data['can_view_staff']    = in_array('view_staff', $allowed);
        // $data['can_manage_salary'] = in_array('manage_salary', $allowed);
        // $data['can_view_reports']  = in_array('view_reports', $allowed);

        return $data;
    }

    /* --------------------------------------------------------------
       OTHER METHODS (unchanged – keep them as-is)
       -------------------------------------------------------------- */
    public function EventAndNotice()
    {
        
        $venue_id = $this->session->userdata('venue_id');
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) { redirect('auth/logout'); return; }

        $this->load->model('Event_model');
        $data['events'] = $this->Event_model->get_all_events();
        $this->load->view('admin/EventAndNotice', array_merge($data, $this->getPermissions($this->venue_id)));
    }

    public function saveEvent()
    {
        $this->load->model('Event_model');
        $data = [
            'name' => $this->input->post('name'),
            'description' => $this->input->post('description'),
            'date' => $this->input->post('date'),
            'time' => $this->input->post('time'),
            'fee' => $this->input->post('fee'),
            'max_participants' => $this->input->post('maxParticipants'),
            'venue' => $this->input->post('venue')
        ];
        $this->Event_model->insert_event($data);
        echo json_encode(['status' => 'success']);
    }

    public function view_participants($event_id)
    {
        $this->load->model('Participant_model');
        $data['event_id'] = $event_id;
        $data['participants'] = $this->Participant_model->get_by_event($event_id);
        $data['event_name'] = $this->Participant_model->get_event_name($event_id);
        $venue_id = $this->session->userdata('venue_id');
        $this->load->view('admin/participants', array_merge($data, $this->getPermissions($venue_id)));
    }

    public function Expenses()
    {
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) { redirect('auth/logout'); return; }

        $this->load->model('Expense_model');
        $this->load->model('Center_model');

        $data['expenses'] = $this->Expense_model->get_expenses_by_center($center_id);
        $data['centers'] = [$this->Center_model->get_center_by_id($center_id)];
        $venue_id = $this->session->userdata('venue_id');

        $this->load->view('admin/Expenses', array_merge($data, $this->getPermissions($venue_id)));
    }

    public function add_expense()
    {
        $this->load->model('Expense_model');
        $this->load->model('Notifications_model');

        $data = [
            'center_id' => $this->session->userdata('venue_id') ?? $this->session->userdata('center_id'),
            'title' => $this->input->post('title'),
            'date' => $this->input->post('date'),
            'amount' => $this->input->post('amount'),
            'category' => $this->input->post('category'),
            'description' => $this->input->post('description'),
            'status' => 'pending',
            'added_by' => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
        ];

        if ($this->Expense_model->insert($data)) {
            $this->session->set_flashdata('success', 'Expense added successfully!');
            $this->Notifications_model->create_notification([
                'user_id' => null,
                'type' => 'expense_request',
                'title' => 'New Expense Added',
                'message' => 'A new expense has been added and needs approval.',
                'item_id' => null
            ]);
        } else {
            $this->session->set_flashdata('error', 'Failed to add expense.');
        }
        redirect('admin/Expenses');
    }

    public function get_center_stats()
    {
        $this->load->library('session');
        $this->load->model('Center_model');
        $this->load->model('Student_model');

        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Not logged in']));
        }

        $center = $this->Center_model->get_by_id($center_id);
        if (!$center) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Center not found']));
        }

        $total = $this->Student_model->count_by_center($center_id);
        $active = (int) $this->db->where('center_id', $center_id)->where('status', 'Active')->count_all_results('students');
        $deactive = (int) $this->db->where('center_id', $center_id)->where('status', 'Deactive')->count_all_results('students');

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'center_name' => $center->name,
                'total_students' => (int) $total,
                'active_students' => $active,
                'deactive_students' => $deactive
            ]));
    }

    public function get_students_ajax()
    {
        $this->load->model('Student_model');
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Not logged in']));
        }

        $page = max(1, (int) $this->input->get('page'));
        $per_page = (int) $this->input->get('per_page') ?: 10;
        $search = $this->input->get('search', TRUE);
        $offset = ($page - 1) * $per_page;

        $students = $this->Student_model->get_students_by_center_paginated($center_id, $per_page, $offset, $search);
        $total = $this->Student_model->count_students_by_center($center_id, $search);

        $payload = [];
        foreach ($students as $s) {
            $payload[] = [
                'id' => $s->id,
                'name' => $s->name,
                'contact' => $s->contact,
                'center' => $s->center_id,
                'batch' => $s->batch_id ?? '',
                'level' => $s->student_progress_category ?? '',
                'status' => $s->status ?? '',
                'created_at' => $s->created_at ?? ''
            ];
        }

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'success' => true,
                'students' => $payload,
                'total' => (int) $total,
                'page' => (int) $page,
                'per_page' => (int) $per_page
            ]));
    }

    public function Leave()
    {
        
        $venue_id = $this->session->userdata('venue_id');
        echo "here";die;
        $this->load->view('admin/Leave', $this->getPermissions($venue_id));
    }

    public function add_leave()
    {
        $data = [
            'user_id' => $this->input->post('user_id'),
            'user_name' => $this->session->userdata('username'),
            'role' => $this->input->post('designation'),
            'leave_type' => $this->input->post('leave_type') == 'Other' ? $this->input->post('leave_type_other') : $this->input->post('leave_type'),
            'from_date' => $this->input->post('from_date'),
            'to_date' => $this->input->post('to_date'),
            'reason' => $this->input->post('reason'),
            'status' => 'pending'
        ];

        if ($this->Leave_model->add_leave($data)) {
            $this->session->set_flashdata('message', 'success');
            $this->session->set_flashdata('msg_text', 'Leave applied successfully!');
        } else {
            $this->session->set_flashdata('message', 'error');
            $this->session->set_flashdata('msg_text', 'Something went wrong.');
        }
        redirect('admin/Leave');
    }

    public function change_status($leave_id, $action)
    {
        $user_role = $this->session->userdata('role');
        $leave = $this->Leave_model->get_leave($leave_id);

        if (($user_role == 'admin' && $leave->role != 'Student') || ($user_role == 'superadmin' && $leave->role != 'Staff')) {
            show_error('No permission.', 403);
            return;
        }

        if (!in_array($action, ['approved', 'rejected'])) {
            show_error('Invalid action.', 400);
            return;
        }

        $this->Leave_model->update_status($leave_id, $action);
        redirect('admin/Leave');
    }

    public function CenterManagement2()
    {
        $venue_id = $this->session->userdata('venue_id');
        $this->load->view('admin/CenterManagement2', $this->getPermissions($venue_id));
    }

    public function New_admission()
    {
        $venue_id = $this->session->userdata('venue_id');
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) { redirect('auth/logout'); return; }
        $this->load->view('admin/New_admission', $this->getPermissions($venue_id));
    }

    public function Re_admission()
    {
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) { redirect('auth/logout'); return; }
        $venue_id = $this->session->userdata('venue_id');
        $this->load->view('admin/Re_admission', $this->getPermissions($venue_id));
    }

    public function Students()
    {
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) { redirect('auth/logout'); return; }

        $this->load->model('Student_model');
        $data['students'] = $this->Student_model->get_studentsbycenter($center_id);
        $this->load->view('admin/Students', array_merge($data, $this->getPermissions($center_id)));
    }

    public function Renew_admission()
    {
        $this->load->view('admin/Renew_admission');
    }

    public function student_details($id = null)
    {
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) { redirect('auth/logout'); return; }
        if (!$id) { redirect('admin/Students'); }

        $data['student'] = $this->Student_model->get_student_by_id($id);
        if (!$data['student']) {
            $this->session->set_flashdata('error', 'Student not found.');
            redirect('admin/Students');
        }

        $data['student_get_current_batch'] = $this->Student_model->get_student_by_id_batch($id);
        $data['student_history'] = $this->Student_model->get_student_by_id_history($id);
        $data['student_history_batch'] = $this->Student_model->get_student_by_id_history_batch($id);

        $this->load->model('Facility_model');
        $data['facilities'] = $this->Facility_model->get_facilities_of_student($id);
        $data['facilities_history'] = $this->Facility_model->get_facilities_history_by_student($id);

        $data['get_overrall_attendance'] = $this->Student_model->get_overrall_attendance_of_std($id);
        $data['student_attendace'] = $this->Student_model->get_student_attendace($id);
        $data['get_last_attendace'] = $this->Student_model->get_last_attendace($id);

        $this->load->view('admin/student_details', array_merge($data, $this->getPermissions($venue_id)));
    }

    public function View_Renew_Students()
    {
        $this->load->view('admin/View_Renew_Students');
    }

    public function get_attendance_ajax()
    {
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'attendance' => []]));
        }

        $this->db->select('attendance.id, attendance.student_id, attendance.date, attendance.time, attendance.status,
                           students.name, students.batch_id AS batch, students.student_progress_category AS level');
        $this->db->from('attendance');
        $this->db->join('students', 'attendance.student_id = students.id', 'left');
        $this->db->where('students.center_id', $center_id);
        $this->db->order_by('attendance.date', 'DESC');
        $this->db->order_by('attendance.time', 'DESC');
        $this->db->limit(200);
        $rows = $this->db->get()->result();

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'attendance' => $rows]));
    }

    public function get_students_chart()
    {
        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        if (!$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'labels' => [], 'data' => []]));
        }

        $this->db->select('student_progress_category, COUNT(*) as total');
        $this->db->from('students');
        $this->db->where('center_id', $center_id);
        $this->db->group_by('student_progress_category');
        $rows = $this->db->get()->result();

        $counts = [];
        foreach ($rows as $row) {
            $key = $row->student_progress_category ?: 'Unknown';
            $counts[$key] = (int) $row->total;
        }

        $labels = ['Beginner', 'Intermediate', 'Advanced'];
        $data = array_map(fn($lbl) => $counts[$lbl] ?? 0, $labels);

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'labels' => $labels, 'data' => $data]));
    }

    public function get_student_by_id($id = null)
    {
        if (!$id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Missing id']));
        }

        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        $role = $this->session->userdata('role');

        $student = $this->db->get_where('students', ['id' => (int)$id])->row_array();
        if (!$student) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Student not found']));
        }

        if ($role !== 'superadmin' && $center_id && (int)$student['center_id'] !== (int)$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Access denied']));
        }

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode(['success' => true, 'student' => $student]));
    }

    public function update_student_ajax()
    {
        $id = $this->input->post('id', TRUE);
        if (!$id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Missing id']));
        }

        $allowed = ['name','contact','parent_name','emergency_contact','email','dob','address','center_id','batch_id','student_progress_category','coach','coordinator','coordinator_phone','batch_time','course_fees','total_fees','paid_amount','remaining_amount','payment_method','admission_date','joining_date','status'];
        $update = [];
        foreach ($allowed as $f) {
            $val = $this->input->post($f, TRUE);
            if ($val !== null) $update[$f] = $val;
        }

        if (empty($update)) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Nothing to update']));
        }

        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        $role = $this->session->userdata('role');

        $student = $this->db->get_where('students', ['id' => (int)$id])->row();
        if (!$student) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Student not found']));
        }

        if ($role !== 'superadmin' && $center_id && (int)$student->center_id !== (int)$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Access denied']));
        }

        $this->db->where('id', (int)$id);
        $ok = $this->db->update('students', $update);

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($ok ? ['success' => true, 'message' => 'Saved'] : ['success' => false, 'message' => 'Update failed']));
    }

    public function delete_student_ajax($id = null)
    {
        if (!$id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Missing id']));
        }

        $center_id = $this->session->userdata('center_id') ?? $this->session->userdata('venue_id');
        $role = $this->session->userdata('role');

        $student = $this->db->get_where('students', ['id' => (int)$id])->row();
        if (!$student) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Student not found']));
        }

        if ($role !== 'superadmin' && $center_id && (int)$student->center_id !== (int)$center_id) {
            return $this->output->set_content_type('application/json')
                ->set_output(json_encode(['success' => false, 'message' => 'Access denied']));
        }

        $this->db->where('id', (int)$id);
        $ok = $this->db->delete('students');

        return $this->output->set_content_type('application/json')
            ->set_output(json_encode($ok ? ['success' => true, 'message' => 'Deleted'] : ['success' => false, 'message' => 'Delete failed']));
    }

    public function FNew_Admission()
    {
        $this->load->view('admin/fNew_Admission');
    }

    public function FRenewNew_Admission()
    {
        $this->load->view('admin/fRenewNew_Admission');
    }

    public function ReAdd()
    {
        $this->load->view('admin/ReAdd');
    }

    public function NAttendance()
    {
        $this->load->view('admin/NAttendance');
    }






    
}