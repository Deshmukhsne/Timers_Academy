<?php
defined('BASEPATH') or exit('No direct script access allowed');

class FinanceModel extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function getcenter()
    {
        $this->db->select('id ,venue_name');
        $query = $this->db->get('venues');


        return $query->result();
    }
    

    // public function getstudents()
    // {
    //     $this->db->select('s.id, s.name, s.total_fees, s.remaining_amount, s.created_at, s.center_id, s.batch_id, 
    //                    b.batch_name as batch_name, c.name as center_name');
    //     $this->db->from('students s');
    //     $this->db->join('batches b', 's.batch_id = b.id', 'left'); 
    //     $this->db->join('center_details c', 's.center_id = c.id', 'left'); 
    //     $query = $this->db->get();

    //     return $query->result();
    // }

  
   public function getstudents()
{
    $this->db->select('
        m.id,
        m.name,
       
        m.created_at ,
        mp.total_fees,
        mp.remaining_fees as remaining_amount,
        v.id AS center_id,
        v.venue_name AS center_name,
        vs.id AS batch_id,
        vs.slot_name AS batch_name,
       
        ms.plan_start_date,
        ms.plan_end_date
    ');

    $this->db->from('members m');
    $this->db->join('member_subscription ms', 'ms.member_id = m.id', 'left');
    $this->db->join('venues v', 'v.id = ms.venue_id', 'left');
    $this->db->join('venue_slots vs', 'vs.id = ms.slot_id', 'left');
    $this->db->join('member_payments mp', 'mp.member_id = m.id', 'left');
    
    $query = $this->db->get();
    return $query->result();
}



    public function getExpensesWithCenter()
{
    $this->db->select('
        expenses.id,
        expenses.center_id,
        expenses.title,
        expenses.date,
        expenses.amount,
        expenses.category,
        expenses.description,
        expenses.type,
        expenses.created_at,
        venues.venue_name as center_name,
        
        venues.location as address
    ');
    $this->db->from('expenses');
    $this->db->join('venues', 'venues.id = expenses.center_id', 'left');
    $this->db->order_by('expenses.date', 'DESC');
    
    $query = $this->db->get();
    return $query->result();
}







}