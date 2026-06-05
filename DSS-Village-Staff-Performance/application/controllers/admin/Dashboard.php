<?php


class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
  
        if($this->session->userdata("username") == "") {
            redirect("login", "refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
            
        }
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        
        $this->load->model('Login_model');
        $result = $this->Login_model->get_data($this->session->userdata('username'));
        foreach($result as $row) {
            $data['full_name'] = $row['full_name'];
            $data['username'] = $row['username'];
            $data['email'] = $row['email'];
            $data['level'] = $row['level'];
        }
        
        $tmp['contents'] = $this->load->view("admin/dashboard/home", $data, TRUE);
        $this->load->view("admin/layout/template", $tmp);
    }

    public function logout()
    {
        $this->session->unset_userdata('login');
        $this->session->unset_userdata('username');
        $this->session->unset_userdata('onlocat');
        redirect("login", "refresh");
    }
}