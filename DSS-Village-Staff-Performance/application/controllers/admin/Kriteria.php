<?php 
class Kriteria extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Mengecek apakah user sudah login atau belum
        if($this->session->userdata("username") == "") {
            redirect("login", "refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
        }
    }

    public function index()
    {
        $this->load->model('Kriteria_model');
        
        $data['title'] = "Kriteria";
        $data['sub_title'] = "Daftar Kriteria";

        $data['hasil']=$this->Kriteria_model->get_data();

        $tmp['contents'] = $this->load->view('admin/kriteria/kriteria_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    
    // Tambah kriteria
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Kriteria_model');
            $this->Kriteria_model->tambah_kriteria($inputan);
            redirect('admin/kriteria', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/kriteria/kriteria_add');
        $this->load->view('admin/layout/footer');
    }
    
    // Ubah kriteria
    public function edit($id_kriteria)
    {
        $this->load->model("Kriteria_model");
        $data['kriteria'] = $this->Kriteria_model->detail_kriteria($id_kriteria);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Kriteria_model->ubah_kriteria($inputan, $id_kriteria);
            redirect('admin/kriteria', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/kriteria/kriteria_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    
    // Hapus kriteria
    public function delete($id_kriteria)
    {
        $this->load->model('Kriteria_model');
        $this->Kriteria_model->hapus_kriteria($id_kriteria);
        redirect('admin/kriteria','refresh');
    }
}
