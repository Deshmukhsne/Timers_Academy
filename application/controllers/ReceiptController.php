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
        echo json_encode(['status' => 'error', 'message' => 'Invalid receipt data']);
        return;
    }

    // Email Config (TLS)
    $config = [
        'protocol'     => 'smtp',
        'smtp_host'    => 'smtp.gmail.com',
        'smtp_port'    => 587,
        'smtp_user'    => 'mtscontactus.pvt@gmail.com',
        'smtp_pass'    => 'uogh dyxk vkyy zwfw', // Google App Password
        'smtp_crypto'  => 'tls',
        'mailtype'     => 'html',
        'charset'      => 'utf-8',
        'newline'      => "\r\n",
        'crlf'         => "\r\n",
        'wordwrap'     => TRUE,
        'smtp_timeout' => 30
    ];

    $this->email->initialize($config);

    // Check if it's a group registration
    if (!empty($payload['group']) && !empty($payload['members']) && is_array($payload['members'])) {
        $sentEmails = [];
        $failedEmails = [];

        foreach ($payload['members'] as $member) {
            if (empty($member['email'])) continue;

            $viewData = [
                'name'           => $member['name'] ?? '',
                'email'          => $member['email'] ?? '',
                'phone'          => $member['phone'] ?? '',
                'gender'         => $member['gender'] ?? '',
                'dob'            => $member['dob'] ?? '',
                'address'        => $member['address'] ?? '',
                'plan_id'        => $payload['plan_id'] ?? '',
                'plan_start_date'=> $payload['plan_start_date'] ?? '',
                'plan_end_date'  => $payload['plan_end_date'] ?? '',
                'plan_fees'      => $payload['plan_fees_per_member'] ?? 0,
                'invoice_id'     => $payload['invoice_id'] ?? '',
                'payment_type'   => $payload['payment_type'] ?? '',
                'total_amount'   => $payload['total_amount'] ?? 0,
                'facilities'     => $member['facilities'] ?? []
            ];

            $message = $this->load->view('email_templates/receipt_template', $viewData, TRUE);

            $this->email->clear(TRUE);
            $this->email->from('mtscontactus.pvt@gmail.com', 'Timeers Badminton Academy');
            $this->email->to($member['email']);
            $this->email->subject('Payment Receipt - Timeers Badminton Academy');
            $this->email->message($message);

            if ($this->email->send()) {
                $sentEmails[] = $member['email'];
            } else {
                $failedEmails[] = [
                    'email' => $member['email'],
                    'error' => $this->email->print_debugger(['headers', 'subject', 'debug'])
                ];
            }
        }

        echo json_encode([
            'status'  => 'success',
            'message' => 'Group emails processed',
            'sent'    => $sentEmails,
            'failed'  => $failedEmails
        ]);
        return;
    }

    // Otherwise send single (individual) member email
    if (empty($payload['email'])) {
        echo json_encode(['status' => 'error', 'message' => 'Recipient email not provided']);
        return;
    }

    $viewData = [
        'name'           => $payload['name'] ?? '',
        'email'          => $payload['email'] ?? '',
        'phone'          => $payload['phone'] ?? '',
        'gender'         => $payload['gender'] ?? '',
        'dob'            => $payload['dob'] ?? '',
        'address'        => $payload['address'] ?? '',
        'plan_id'        => $payload['plan_id'] ?? '',
        'plan_start_date'=> $payload['plan_start_date'] ?? '',
        'plan_end_date'  => $payload['plan_end_date'] ?? '',
        'plan_fees'      => $payload['plan_fees'] ?? 0,
        'invoice_id'     => $payload['invoice_id'] ?? '',
        'payment_type'   => $payload['payment_type'] ?? '',
        'total_amount'   => $payload['total_amount'] ?? 0,
        'facilities'     => $payload['facilities'] ?? []
    ];

    $message = $this->load->view('email_templates/receipt_template', $viewData, TRUE);

    $this->email->from('mtscontactus.pvt@gmail.com', 'Timeers Badminton Academy');
    $this->email->to($viewData['email']);
    $this->email->subject('Payment Receipt - Timeers Badminton Academy');
    $this->email->message($message);

    if ($this->email->send()) {
        echo json_encode(['status' => 'success', 'message' => 'Receipt sent to ' . $viewData['email']]);
    } else {
        echo json_encode([
            'status'  => 'error',
            'message' => $this->email->print_debugger(['headers', 'subject', 'debug'])
        ]);
    }
}

}
