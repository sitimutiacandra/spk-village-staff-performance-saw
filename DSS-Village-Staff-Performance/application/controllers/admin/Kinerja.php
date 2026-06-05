<?php 
class Kinerja extends CI_Controller {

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
        $this->load->model('Kinerja_model');
        
        $data['title'] = "Kinerja";
        $data['sub_title'] = "Daftar Kinerja";

        $data['hasil']=$this->Kinerja_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/kinerja/kinerja_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Kinerja_model');
            $this->Kinerja_model->tambah_kinerja($inputan);
            redirect('admin/kinerja', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/kinerja/kinerja_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_kinerja)
    {
        $this->load->model("Kinerja_model");
        $data['nilai'] = $this->Kinerja_model->detail_kinerja($id_kinerja);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Kinerja_model->ubah_kinerja($inputan, $id_kinerja);
            redirect('admin/kinerja', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/kinerja/kinerja_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_kinerja)
    {
        $this->load->model('Kinerja_model');
        $this->Kinerja_model->hapus_kinerja($id_kinerja);
        redirect('admin/kinerja','refresh');
    }
}
