<?php 
class Normalisasi extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Normalisasi_model');

        if($this->session->userdata("username") == "") {
            redirect("login", "refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
        }
    }

    public function index()
    {
        $this->load->model('Normalisasi_model');
        
        $data['title'] = "Normalisasi";
        $data['sub_title'] = "Daftar Normalisasi";

        $data['hasil']=$this->Normalisasi_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/normalisasi/normalisasi_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Normalisasi_model');
            $this->Normalisasi_model->tambah_normalisasi($inputan);
            redirect('admin/normalisasi', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/normalisasi/normalisasi_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_normalisasi)
    {
        $this->load->model("Normalisasi_model");
        $data['normalisasi'] = $this->Normalisasi_model->detail_normalisasi($id_normalisasi);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Normalisasi_model->ubah_normalisasi($inputan, $id_normalisasi);
            redirect('admin/normalisasi', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/normalisasi/normalisasi_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_normalisasi)
    {
        $this->load->model('Normalisasi_model');
        $this->Normalisasi_model->hapus_normalisasi($id_normalisasi);
        redirect('admin/normalisasi','refresh');
    }
}
