<?php

class Login extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
    }

    public function index() {
        $tmp['title'] = 'Login';
        $this->load->view('admin/login', $tmp);
        
    }

    public function auth() {
        if($this->input->post('username') == '' && $this->input->post('password') == '') {
            $this->session->set_flashdata('msg', "Inputan tidak boleh kosong");
            redirect("login", "refresh");
        } else {
            $this->form_validation->set_rules('username', 'username', 'trim|required|xss_clean');
            $this->form_validation->set_rules('password', 'password', 'trim|required|xss_clean');

            if($this->form_validation->run() == FALSE) {
                $this->session->set_flashdata('msg', "Username / password anda tidak valid!");
                redirect("login", 'refresh');
            } else {
                $encrypt_pass = md5($this->input->post('password'));

                // mengecek keduanya
                $username = $this->input->post('username');
                $password = $encrypt_pass;
                
                $result = $this->Login_model->get_data($username);

                // mengecek apakan username dan password benar
                if($this->Login_model->login($username, $password)) {
                    foreach($result as $row) {
                       $sess_array = array(
                           'username' => $row['username']
                       );
                       $this->session->set_userdata('login', $sess_array);
                       $this->session->set_userdata('username', $row['username']);
                    }
                    redirect("dashboard", "location");
                } else {
                    $this->session->set_flashdata('msg', "Username / password anda salah !");
                    redirect("login", 'refresh');
                }
            }
        }
    }
}