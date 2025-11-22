<?php
defined('BASEPATH') or exit('No direct script access allowed');

class NovaBeaconController extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('AetherPulseModel');
    }

    // Fetch unread count
    public function unread_count()
    {
        $count = $this->AetherPulseModel->getUnreadCount();
        echo json_encode(['count' => $count]);
    }

    // Fetch list of unread notifications
    public function list_unread()
    {
        $data = $this->AetherPulseModel->getUnreadNotifications();
        echo json_encode($data);
    }

    // Mark all as read
    public function mark_read()
    {
        $this->AetherPulseModel->markAllRead();
        echo json_encode(['success' => true]);
    }

    // (Optional) API endpoint to simulate/test adding notifications
    public function test_add()
    {
        $this->AetherPulseModel->addNotification(
            'Test',
            'System Alert',
            'This is a test notification from NovaBeaconController'
        );
        echo "Test notification added!";
    }
}
