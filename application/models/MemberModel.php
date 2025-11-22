<?php
class MemberModel extends CI_Model {
    public function insert($data) {
        $this->db->insert('members', $data);
        return $this->db->insert_id();
    }
    public function saveFees($data)
{
    // Check if member already has a fees record
    $exists = $this->db->get_where('member_fees', ['member_id' => $data['member_id']])->row();

    if ($exists) {
        return $this->db->where('member_id', $data['member_id'])->update('member_fees', $data);
    } else {
        return $this->db->insert('member_fees', $data);
    }
}

}
