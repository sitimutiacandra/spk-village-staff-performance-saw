<?php 
class User extends CI_Controller {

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
        $this->load->model('User_model');
        
        $data['title'] = "User";
        $data['sub_title'] = "Daftar Usert";

        $data['hasil']=$this->User_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/user/user_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('User_model');
            $this->User_model->tambah_user($inputan);
            redirect('admin/user', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/user/user_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_user)
    {
        $this->load->model("User_model");
        $data['usr'] = $this->User_model->detail_user($id_user);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->User_model->ubah_user($inputan, $id_user);
            redirect('admin/user', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/user/user_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_user)
    {
        $this->load->model('User_model');
        $this->User_model->hapus_user($id_user);
        redirect('admin/user','refresh');
    }
}