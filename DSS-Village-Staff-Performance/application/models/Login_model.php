<?php 

class Login_model extends CI_Model {
    
    public $id_user, $username, $full_name, $password, $email, $level;
    
    public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }

    public function login($username, $password) 
    {
        $result = $this->db->get_where('user', array('username' => $username))->result_array();
        
        foreach($result as $row) {
            return ($row['username'] === $username && $row['password'] === $password) ? TRUE : FALSE;
        }
    }

    public function get_data($username)
    {
        return $this->db->get_where('user', array('username' => $username))->result_array();
    }
    
}