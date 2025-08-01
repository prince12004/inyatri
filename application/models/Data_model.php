<?php


class Data_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }


    public function get_city()
    {
        $query = $this->db->where('status',1)
                          ->get('city');
        return $query->result();
    }

    public function insert_user($data)
    {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function get_user_by_email($email)
    {
        $query = $this->db->where('email', $email)
                          ->get('users');
        return $query->row();
    }

    public function get_cars_by_location_and_dates($location, $pickup_datetime, $return_datetime)
    {
        $this->db->where('city', $location);
        //$this->db->where('pickup_datetime >=', $pickup_datetime);
        //$this->db->where('return_datetime <=', $return_datetime);
        $query = $this->db->get('car');
        return $query->result();
    }

}