<?php
defined('BASEPATH') or exit('No direct script access allowed');

class AetherPulseModel extends CI_Model
{
    private $table = 'system_signals';

    // Add a notification and specify who should receive it
    public function addNotification($type, $title, $message, $target_role = 'all')
    {
        $data = [
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'target_role' => $target_role
        ];
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    // Get only notifications for current user's role
    // public function getUnreadNotifications()
    // {
    //     $user_role = $this->session->userdata('role') ?? 'all';

    //     return $this->db
    //         ->where('is_read', 0)
    //         ->group_start()
    //         ->where('target_role', 'all')
    //         ->or_where('target_role', $user_role)
    //         ->group_end()
    //         ->order_by('created_at', 'DESC')
    //         ->get($this->table)
    //         ->result_array();
    // }

    public function getUnreadCount()
    {
        $user_role = $this->session->userdata('role') ?? 'all';

        return $this->db
            ->where('is_read', 0)
            ->group_start()
            ->where('target_role', 'all')
            ->or_where('target_role', $user_role)
            ->group_end()
            ->count_all_results($this->table);
    }

    public function markAllRead()
    {
        $user_role = $this->session->userdata('role') ?? 'all';

        $this->db
            ->group_start()
            ->where('target_role', 'all')
            ->or_where('target_role', $user_role)
            ->group_end()
            ->set('is_read', 1)
            ->update($this->table);
    }
    public function getUnreadNotifications()
    {
        // First try unread
        $unread = $this->db->where('is_read', 0)
            ->order_by('created_at', 'DESC')
            ->limit(10)
            ->get($this->table)
            ->result_array();

        if (!empty($unread)) return $unread;

        // Fallback: show last 10 (even if read), so UI doesn’t look empty
        return $this->db->order_by('created_at', 'DESC')
            ->limit(5)
            ->get($this->table)
            ->result_array();
    }
}
