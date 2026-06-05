<?php 
class Bobot extends CI_Controller {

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
        $this->load->model('Bobot_model');
        
        $data['title'] = "Bobot";
        $data['sub_title'] = "Daftar Bobot";

        $data['hasil']=$this->Bobot_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/bobot/bobot_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Bobot_model');
            $this->Bobot_model->tambah_bobot($inputan);
            redirect('admin/bobot', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/bobot/bobot_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_bobot)
    {
        $this->load->model("Bobot_model");
        $data['bobot'] = $this->Bobot_model->detail_bobot($id_bobot);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Bobot_model->ubah_bobot($inputan, $id_bobot);
            redirect('admin/bobot', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/bobot/bobot_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_bobot)
    {
        $this->load->model('Bobot_model');
        $this->Bobot_model->hapus_bobot($id_bobot);
        redirect('admin/bobot','refresh');
    }
}
