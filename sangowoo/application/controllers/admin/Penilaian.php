<?php 
class Penilaian extends CI_Controller {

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
        $this->load->model('Penilaian_model');
        
        $data['title'] = "Penilaian";
        $data['sub_title'] = "Daftar Penilaian";

        $data['hasil']=$this->Penilaian_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/penilaian/penilaian_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Penilaian_model');
            $this->Penilaian_model->tambah_penilaian($inputan);
            redirect('admin/penilaian', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/penilaian/penilaian_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_penilaian)
    {
        $this->load->model("Penilaian_model");
        $data['nilai'] = $this->Penilaian_model->detail_penilaian($id_penilaian);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Penilaian_model->ubah_penilaian($inputan, $id_penilaian);
            redirect('admin/penilaian', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/penilaian/penilaian_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_penilaian)
    {
        $this->load->model('Penilaian_model');
        $this->Penilaian_model->hapus_penilaian($id_penilaian);
        redirect('admin/penilaian','refresh');
    }
}
