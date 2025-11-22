<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Analytics extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Analytics_model');
        $this->load->library('session');
        $this->load->helper('download');
        $this->load->database();

        if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'superadmin') {
            redirect('login');
        }
    }

    public function index() {
        $this->load->view('superadmin/analytics/overall_report');
    }

    public function get_dashboard_data() {
        $data = [
            // KPIs
            'total_revenue' => $this->Analytics_model->get_total_revenue(),
            'total_expenses' => $this->Analytics_model->get_total_expenses(),
            'total_students' => $this->Analytics_model->get_total_students(),
            'active_students' => $this->Analytics_model->get_active_students(),
            'total_batches' => $this->Analytics_model->get_total_batches(),
            'total_centers' => $this->Analytics_model->get_total_centers(),
            'total_staff' => $this->Analytics_model->get_total_staff(),
            'total_events' => $this->Analytics_model->get_total_events(),
            'total_attendances' => $this->Analytics_model->get_total_attendances(),

            // Revenue
            'outstanding_fees' => $this->Analytics_model->get_outstanding_fees(),
            'event_fees' => $this->Analytics_model->get_event_fees(),
            'facility_revenue' => $this->Analytics_model->get_facility_revenue_sum(),

            // Students by Level
            'beginner_students' => $this->Analytics_model->get_beginner_students(),
            'intermediate_students' => $this->Analytics_model->get_intermediate_students(),
            'advanced_students' => $this->Analytics_model->get_advanced_students(),

            // Staff
            'admins' => $this->Analytics_model->get_admins(),
            'coaches' => $this->Analytics_model->get_coaches(),
            'managers' => $this->Analytics_model->get_managers(),
            'coordinators' => $this->Analytics_model->get_coordinators(),

            // Events
            'total_participants' => $this->Analytics_model->get_total_participants(),
            'total_event_revenue' => $this->Analytics_model->get_total_event_revenue(),
            'upcoming_events' => $this->Analytics_model->get_upcoming_events(),

            // Attendance
            'present_count' => $this->Analytics_model->get_present_count(),
            'absent_count' => $this->Analytics_model->get_absent_count(),

            // Charts
            'monthly_revenue' => $this->Analytics_model->get_monthly_revenue(),
            'student_distribution' => $this->Analytics_model->get_student_distribution(),
            'revenue_vs_expense' => $this->Analytics_model->get_revenue_vs_expense(),
            'batch_distribution' => $this->Analytics_model->get_batch_distribution(),
            'staff_distribution' => $this->Analytics_model->get_staff_distribution(),
            'attendance_trend' => $this->Analytics_model->get_attendance_trend()
        ];

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function get_table_data() {
        $type = $this->input->get('type');
        $page = $this->input->get('page') ?: 1;
        $per_page = 10;
        $data = ['records' => [], 'total_records' => 0];

        switch ($type) {
            case 'facility_revenue':
                $data['records'] = $this->Analytics_model->get_facility_revenue_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_facilities();
                break;
            case 'event_revenue':
                $data['records'] = $this->Analytics_model->get_event_revenue_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_events();
                break;
            case 'student_fees':
                $data['records'] = $this->Analytics_model->get_student_fees_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->get_total_students();
                break;
            case 'expenses':
                $data['records'] = $this->Analytics_model->get_expenses_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_expenses();
                break;
            case 'students':
                $data['records'] = $this->Analytics_model->get_students_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->get_total_students();
                break;
            case 'batches':
                $data['records'] = $this->Analytics_model->get_batches_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_batches();
                break;
            case 'centers':
                $data['records'] = $this->Analytics_model->get_centers_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_centers();
                break;
            case 'staff':
                $data['records'] = $this->Analytics_model->get_staff_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_staff();
                break;
            case 'events':
                $data['records'] = $this->Analytics_model->get_events_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_events();
                break;
            case 'attendance':
                $data['records'] = $this->Analytics_model->get_attendance_details($page, $per_page);
                $data['total_records'] = $this->Analytics_model->count_attendances();
                break;
            default:
                $data['error'] = 'Invalid type';
        }

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function export_csv() {
        // Same as before, but updated headers will reflect new columns
        // (You can extend this later)
        // For now, keep existing logic
        $this->load->view('superadmin/analytics/export_csv', $_GET);
    }
}