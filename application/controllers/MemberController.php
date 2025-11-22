<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MemberController extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    public function registerMemberallok()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
            return;
        }

        $this->db->trans_start();

        try {
            // Common subscription data
            $subscription = [

                'venue_id'        => $input['venue_id'] ?? null,
                'court_id'        => $input['court_id'] ?? null,
                'slot_id'         => $input['slot_id'] ?? null,
                'plan_id'         => $input['plan_id'] ?? null,
                'plan_start_date' => $input['plan_start_date'] ?? null,
                'plan_end_date'   => $input['plan_end_date'] ?? null,
            ];

            $this->db->insert('member_subscription', $subscription);
            $subscription_id = $this->db->insert_id();

            $response = ['status' => 'success'];

            // CASE 1: GROUP REGISTRATION
            if (!empty($input['group']) && !empty($input['members'])) {
                $group_id = $input['group_id'] ?? 'GRP-' . time() . rand(100, 999);

                foreach ($input['members'] as $m) {
                    $member = [
                        'group_id'     => $group_id,
                        'name'         => $m['name'],
                        'gender'       => $m['gender'],
                        'email'        => $m['email'],
                        'phone'        => $m['phone'],
                        'dob'          => $m['dob'],
                        'blood_group'  => $m['blood_group'] ?? null,
                        'address'      => $m['address'],
                        'joining_date' => date('Y-m-d'),
                    ];
                    $this->db->insert('members', $member);
                    $member_id = $this->db->insert_id();

                    // Link member to subscription
                    $this->db->insert('member_subscription_link', [
                        'subscription_id' => $subscription_id,
                        'member_id'       => $member_id
                    ]);

                    // Save facilities
                    if (!empty($m['facilities'])) {
                        foreach ($m['facilities'] as $f) {
                            $this->db->insert('member_facilities', [
                                'member_id'           => $member_id,
                                'facility_id'         => $f['id'],
                                'facility_start_date' => $f['start_date'] ?? null,
                                'facility_end_date'   => $f['end_date'] ?? null,
                                'rent'                => $f['rent'] ?? 0
                            ]);
                        }
                    }
                }

                // One payment for group
                $this->db->insert('member_payments', [
                    'group_id'         => $group_id,
                    'invoice_id'       => $input['invoice_id'],
                    'invoice_date'     => $input['invoice_date'],
                    'discount_percent' => $input['discount_percent'] ?? 0,
                    'payment_type'     => $input['payment_type'],
                    'total_amount'     => $input['total_amount'],
                    'created_at'       => date('Y-m-d H:i:s')
                ]);

                $response['group_id'] = $group_id;
                $response['message']  = 'Group registered successfully';
            }

            // CASE 2: INDIVIDUAL REGISTRATION
            else {
                $member = [
                    'group_id'     => null,
                    'name'         => $input['name'],
                    'gender'       => $input['gender'],
                    'email'        => $input['email'],
                    'phone'        => $input['phone'],
                    'dob'          => $input['dob'],
                    'blood_group'  => $input['blood_group'] ?? null,
                    'address'      => $input['address'],
                    'alt_phone'    => $input['alt_phone'] ?? null,
                    'joining_date' => $input['joining_date'] ?? date('Y-m-d'),
                    'document_path' => $input['document_path'] ?? null
                ];
                $this->db->insert('members', $member);
                $member_id = $this->db->insert_id();

                // Link to subscription
                $this->db->insert('member_subscription_link', [
                    'subscription_id' => $subscription_id,
                    'member_id'       => $member_id
                ]);

                // Facilities
                if (!empty($input['facilities'])) {
                    foreach ($input['facilities'] as $f) {
                        $this->db->insert('member_facilities', [
                            'member_id'           => $member_id,
                            'facility_id'         => $f['id'],
                            'facility_start_date' => $f['start_date'],
                            'facility_end_date'   => $f['end_date'],
                            'rent'                => $f['rent']
                        ]);
                    }
                }

                // Payment
                $this->db->insert('member_payments', [
                    'member_id'        => $member_id,
                    'invoice_id'       => $input['invoice_id'],
                    'invoice_date'     => $input['invoice_date'],
                    'discount_percent' => $input['discount_percent'] ?? 0,
                    'payment_type'     => $input['payment_type'],
                    'total_amount'     => $input['total_amount'],
                    'created_at'       => date('Y-m-d H:i:s')
                ]);

                $response['member_id'] = $member_id;
                $response['message']   = 'Member registered successfully';
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed');
            }

            echo json_encode($response);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode([
                'status'  => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
   public function registerMember() {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
            return;
        }

        $this->db->trans_start();

        try {
            $response = ['status' => 'success'];
            $member_ids = [];

            // CASE 1: GROUP REGISTRATION
            if (!empty($input['group']) && !empty($input['members'])) {
                $group_id = $input['group_id'] ?? 'GRP-' . time() . rand(100, 999);

                foreach ($input['members'] as $m) {
                    $member = [
                        'group_id'     => $group_id,
                        'name'         => $m['name'],
                        'gender'       => $m['gender'],
                        'email'        => $m['email'],
                        'phone'        => $m['phone'],
                        'dob'          => $m['dob'],
                        'blood_group'  => $m['blood_group'] ?? null,
                        'address'      => $m['address'],
                        
                        'joining_date' => date('Y-m-d'),
                    ];
                    $this->db->insert('members', $member);
                    $member_id = $this->db->insert_id();
                    $member_ids[] = $member_id;

                    $subscription = [
                        'member_id'       => $member_id,
                        'venue_id'        => $input['venue_id'] ?? null,
                        'court_id'        => $input['court_id'] ?? null,
                        'slot_id'         => $input['slot_id'] ?? null,
                            'staff_id'        => $input['staff_id'] ?? null,   // ✅ ADDED

                        'plan_id'         => $input['plan_id'] ?? null,
                        'plan_start_date' => $input['plan_start_date'] ?? null,
                        'plan_end_date'   => $input['plan_end_date'] ?? null,
                    ];
                    $this->db->insert('member_subscription', $subscription);

                    if (!empty($m['facilities'])) {
                        foreach ($m['facilities'] as $f) {
                            $this->db->insert('member_facilities', [
                                'member_id'           => $member_id,
                                'facility_id'         => $f['id'],
                                'facility_start_date' => $f['start_date'] ?? null,
                                'facility_end_date'   => $f['end_date'] ?? null,
                                'rent'                => $f['rent'] ?? 0
                            ]);
                        }
                    }
                }

                $this->db->insert('member_payments', [
                    'group_id'         => $group_id,
                    'invoice_id'       => $input['invoice_id'],
                    'invoice_date'     => $input['invoice_date'],
                    'discount_percent' => $input['discount_percent'] ?? 0,
                    'payment_type'     => $input['payment_type'],
                    'total_amount'     => $input['total_amount'],
                    'created_at'       => date('Y-m-d H:i:s')
                ]);

                $response['group_id'] = $group_id;
                $response['member_ids'] = $member_ids;
            }

            // CASE 2: INDIVIDUAL REGISTRATION
            else {
                $member = [
                    'group_id'     => null,
                    'name'         => $input['name'],
                    'gender'       => $input['gender'],
                    'email'        => $input['email'],
                    'phone'        => $input['phone'],
                    'dob'          => $input['dob'],
                    'blood_group'  => $input['blood_group'] ?? null,
                    'address'      => $input['address'],
                    'alt_phone'    => $input['alt_phone'] ?? null,
                    'joining_date' => $input['joining_date'] ?? date('Y-m-d'),
                    'document_path' => $input['document_path'] ?? null
                ];
                $this->db->insert('members', $member);
                $member_id = $this->db->insert_id();
                $member_ids[] = $member_id;

                $subscription = [
                    'member_id'       => $member_id,
                    'venue_id'        => $input['venue_id'] ?? null,
                    'court_id'        => $input['court_id'] ?? null,
                    'slot_id'         => $input['slot_id'] ?? null,
                        'staff_id'        => $input['staff_id'] ?? null,   // ✅ ADDED

                    'plan_id'         => $input['plan_id'] ?? null,
                    'plan_start_date' => $input['plan_start_date'] ?? null,
                    'plan_end_date'   => $input['plan_end_date'] ?? null,
                ];
                $this->db->insert('member_subscription', $subscription);

                if (!empty($input['facilities'])) {
                    foreach ($input['facilities'] as $f) {
                        $this->db->insert('member_facilities', [
                            'member_id'           => $member_id,
                            'facility_id'         => $f['id'],
                            'facility_start_date' => $f['start_date'],
                            'facility_end_date'   => $f['end_date'],
                            'rent'                => $f['rent']
                        ]);
                    }
                }

                $this->db->insert('member_payments', [
                    'member_id'        => $member_id,
                    'invoice_id'       => $input['invoice_id'],
                    'invoice_date'     => $input['invoice_date'],
                    'discount_percent' => $input['discount_percent'] ?? 0,
                    'payment_type'     => $input['payment_type'],
                    'total_amount'     => $input['total_amount'],
                    'created_at'       => date('Y-m-d H:i:s')
                ]);

                $response['member_id'] = $member_id;
                $response['member_ids'] = $member_ids;
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed');
            }

            echo json_encode($response);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function getMember()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $member_id = $input['member_id'] ?? null;

        if (!$member_id) {
            echo json_encode(['status' => 'error', 'message' => 'Member ID required']);
            return;
        }

        $this->db->select('m.*, ms.*, mp.*, mf.*');
        $this->db->from('members m');
        $this->db->join('member_subscription ms', 'ms.member_id = m.id', 'left');
        $this->db->join('member_payments mp', 'mp.member_id = m.id', 'left');
        $this->db->join('member_facilities mf', 'mf.member_id = m.id', 'left');
        $this->db->where('m.id', $member_id);
        $query = $this->db->get();

        if ($query->num_rows() == 0) {
            echo json_encode(['status' => 'error', 'message' => 'Member not found']);
            return;
        }

        $data = $query->row_array();
        $facilities = $this->db->get_where('member_facilities', ['member_id' => $member_id])->result_array();

        echo json_encode([
            'status' => 'success',
            'data' => [
                'id' => $data['id'],
                'name' => $data['name'],
                'gender' => $data['gender'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'dob' => $data['dob'],
                'blood_group' => $data['blood_group'],
                'address' => $data['address'],
                'alt_phone' => $data['alt_phone'],
                'joining_date' => $data['joining_date'],
                'venue_id' => $data['venue_id'],
                'court_id' => $data['court_id'],
                'slot_id' => $data['slot_id'],
                'plan_id' => $data['plan_id'],
                'plan_start_date' => $data['plan_start_date'],
                'plan_end_date' => $data['plan_end_date'],
                'discount_percent' => $data['discount_percent'],
                'payment_type' => $data['payment_type'],
                'invoice_id' => $data['invoice_id'],
                'invoice_date' => $data['invoice_date'],
                'facilities' => $facilities
            ]
        ]);
    }
    public function updateMember()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        if (!$input) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid JSON']);
            return;
        }

        $member_id = $input['member_id'] ?? null;
        if (!$member_id) {
            echo json_encode(['status' => 'error', 'message' => 'Member ID required']);
            return;
        }

        $this->db->trans_start();

        try {
            // 1. UPDATE MAIN MEMBER
            $member = [
                'name'        => $input['name'],
                'gender'      => $input['gender'],
                'email'       => $input['email'],
                'phone'       => $input['phone'],
                'dob'         => $input['dob'],
                'blood_group' => $input['blood_group'] ?? null,
                'address'     => $input['address'],
                'alt_phone'   => $input['alt_phone'] ?? null,
                'joining_date' => $input['joining_date'] ?? date('Y-m-d'),
                'document_path' => $input['document_path'] ?? null
            ];
            $this->db->where('id', $member_id)->update('members', $member);

            // 2. UPDATE SUBSCRIPTION
            $subscription = [
                'venue_id'        => $input['venue_id'],
                'court_id'        => $input['court_id'],
                'slot_id'         => $input['slot_id'],
                'plan_id'         => $input['plan_id'],
                'plan_start_date' => $input['plan_start_date'],
                'plan_end_date'   => $input['plan_end_date']
            ];
            $this->db->where('member_id', $member_id)->update('member_subscription', $subscription);

            // 3. DELETE OLD FACILITIES
            $this->db->where('member_id', $member_id)->delete('member_facilities');

            // 4. INSERT NEW FACILITIES
            if (!empty($input['facilities'])) {
                foreach ($input['facilities'] as $f) {
                    $this->db->insert('member_facilities', [
                        'member_id'           => $member_id,
                        'facility_id'         => $f['id'],
                        'facility_start_date' => $f['start_date'],
                        'facility_end_date'   => $f['end_date'],
                        'rent'                => $f['rent']
                    ]);
                }
            }

            // 5. UPDATE PAYMENT
            $payment = [
                'invoice_id'       => $input['invoice_id'],
                'invoice_date'     => $input['invoice_date'],
                'discount_percent' => $input['discount_percent'] ?? 0,
                'payment_type'     => $input['payment_type'],
                'total_amount'     => $input['total_amount'],
            ];
            $this->db->where('member_id', $member_id)->update('member_payments', $payment);

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Update failed');
            }

            echo json_encode([
                'status' => 'success',
                'message' => 'Member updated successfully',
                'member_id' => $member_id
            ]);
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode([
                'status' => 'error',
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
  
    public function getExpiringMembers()
    {
        // Calculate current date and next 3 days date
        $today = date('Y-m-d');
        $nextThreeDays = date('Y-m-d', strtotime('+3 days'));

        // Fetch members with membership ending within 3 days
        $this->db->select('m.id, m.name, s.plan_end_date, s.plan_start_date');
        $this->db->from('members m');
        $this->db->join('member_subscription s', 's.member_id = m.id', 'inner');
        $this->db->where('DATE(s.plan_end_date) >=', $today);
        $this->db->where('DATE(s.plan_end_date) <=', $nextThreeDays);
        $query = $this->db->get();

        $result = $query->result_array();

        if (!empty($result)) {
            echo json_encode([
                'status' => 'success',
                'count' => count($result),
                'members' => $result
            ]);
        } else {
            echo json_encode([
                'status' => 'success',
                'count' => 0,
                'members' => [],
                'message' => 'No memberships ending in next 3 days.'
            ]);
        }
    }
    // -------------------------------------------------------------------
    //  SAVE INSTALLMENTS (separate function – can be called from any registration)
    // -------------------------------------------------------------------

   public function saveInstallment() {
        $postData = json_decode(file_get_contents('php://input'), true);

        if (empty($postData['member_id']) || empty($postData['installments'])) {
            echo json_encode(['status' => 'error', 'message' => 'Missing data.']);
            return;
        }

        $member_id = $postData['member_id'];
        $installments = $postData['installments'];

        $this->db->trans_start();

        try {
            foreach ($installments as $inst) {
                $data = [
                    'member_id' => $member_id,
                    'amount' => $inst['amount'],
                    'due_date' => $inst['due_date'],
                    'status' => 'Pending',
                    'created_at' => date('Y-m-d H:i:s')
                ];
                $this->db->insert('installments', $data);
            }

            $this->db->trans_complete();

            if ($this->db->trans_status() === FALSE) {
                echo json_encode(['status' => 'error', 'message' => 'Failed to save installments.']);
            } else {
                echo json_encode(['status' => 'success', 'message' => 'Installments saved!']);
            }
        } catch (Exception $e) {
            $this->db->trans_rollback();
            echo json_encode(['status' => 'error', 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    public function saveFees()
    {
        $post = json_decode(file_get_contents("php://input"), true);
        if (!$post || empty($post['member_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid input data']);
            return;
        }

        $data = [
            'member_id' => $post['member_id'],
            'total_fees' => $post['total_fees'],
            'fees_paid' => $post['fees_paid'],
            'remaining_fees' => $post['remaining_fees']
        ];

        $this->load->model('MemberModel');
        $result = $this->MemberModel->saveFees($data);

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Fees saved successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save fees']);
        }
    }
    public function receipt($member_id)
{
    $member = $this->db->get_where('members', ['id' => $member_id])->row_array();
    $installments = $this->db->get_where('installments', ['member_id' => $member_id])->result_array();

    $data = [
        'invoice_id'     => $member['invoice_id'],
        'invoice_date'   => $member['invoice_date'],
        'member_name'    => $member['name'],
        'member_email'   => $member['email'],
        'member_phone'   => $member['phone'],
        'member_gender'  => $member['gender'],
        'member_address' => $member['address'],
        'plan_name'      => $member['plan_name'],
        'plan_start'     => $member['plan_start_date'],
        'plan_end'       => $member['plan_end_date'],
        'facility_names' => $member['facilities'] ?? '',
        'payment_type'   => $member['payment_type'],
        'plan_fees'      => $member['plan_fees'],
        'facility_fees'  => $member['facility_fees'],
        'discount'       => $member['discount'],
        'total_amount'   => $member['total_amount'],
        'installments'   => $installments
    ];

    $this->load->view('superadmin/receipt_view', $data);
}

}
