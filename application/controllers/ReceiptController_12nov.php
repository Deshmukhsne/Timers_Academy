<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ReceiptController extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->library('email');
    }

    public function sendReceiptEmail() {
        $json = $this->input->post('receiptData');
        $payload = json_decode($json, true);

        if (empty($payload) || !is_array($payload)) {
            echo json_encode(['status'=>'error','message'=>'Invalid receipt data']);
            return;
        }
        if (empty($payload['email'])) {
            echo json_encode(['status'=>'error','message'=>'Recipient email not provided']);
            return;
        }

        // EMAIL CONFIG (TLS recommended)
        $config = [
            'protocol'   => 'smtp',
            'smtp_host'  => 'smtp.gmail.com',
            'smtp_port'  => 587,
            'smtp_user'  => 'mtscontactus.pvt@gmail.com',
            'smtp_pass'  => 'uogh dyxk vkyy zwfw',    // create App Password in Google account
            'smtp_crypto'=> 'tls',
            'mailtype'   => 'html',
            'charset'    => 'utf-8',
            'newline'    => "\r\n",
            'crlf'       => "\r\n",
            'wordwrap'   => TRUE,
            'smtp_timeout'=> 30
        ];

        $this->email->initialize($config);

        // Prepare view data with safe defaults
        $viewData = [
            'name' => $payload['name'] ?? '',
            'email'=> $payload['email'] ?? '',
            'phone'=> $payload['phone'] ?? '',
            'gender'=> $payload['gender'] ?? '',
            'dob' => $payload['dob'] ?? '',
            'address'=> $payload['address'] ?? '',
            'plan_id'=> $payload['plan_id'] ?? '',
            'plan_start_date'=> $payload['plan_start_date'] ?? '',
            'plan_end_date'=> $payload['plan_end_date'] ?? '',
            'plan_fees'=> $payload['plan_fees'] ?? 0,
            'invoice_id'=> $payload['invoice_id'] ?? '',
            'payment_type'=> $payload['payment_type'] ?? '',
            'total_amount'=> $payload['total_amount'] ?? 0,
            'facilities'=> $payload['facilities'] ?? []
        ];

        // Build message by loading view (safer & cleaner)
        $message = $this->load->view('email_templates/receipt_template', $viewData, TRUE);

        $this->email->from('mtscontactus.pvt@gmail.com', 'Timeers Badminton Academy');
        $this->email->to($viewData['email']);
        $this->email->subject('Payment Receipt - Timeers Badminton Academy');
        $this->email->message($message);

        if ($this->email->send()) {
            echo json_encode(['status' => 'success', 'message' => 'Receipt sent successfully to ' . $viewData['email']]);
        } else {
            // return the email debug output to help debug connection/auth issues
            echo json_encode(['status' => 'error', 'message' => $this->email->print_debugger(['headers','subject','debug'])]);
        }
    }
}
