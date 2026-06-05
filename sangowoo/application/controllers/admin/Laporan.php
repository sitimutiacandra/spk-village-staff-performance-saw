<?php 
class Laporan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Laporan_model');

        if($this->session->userdata("username") == "") {
            redirect("login", "refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
        }
    }

    public function index()
    {
        $this->load->model('Laporan_model');
        
        $data['title'] = "Laporan";
        $data['sub_title'] = "Daftar Laporan";

        $data['hasil']=$this->Laporan_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/laporan/laporan_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Laporan_model');
            $this->Laporan_model->tambah_laporan($inputan);
            redirect('admin/laporan', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/laporan/laporan_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_laporan)
    {
        $this->load->model("Laporan_model");
        $data['laporan'] = $this->Laporan_model->detail_laporan($id_laporan);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Laporan_model->ubah_laporan($inputan, $id_laporan);
            redirect('admin/laporan', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/laporan/laporan_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_laporan)
    {
        $this->load->model('Laporan_model');
        $this->Laporan_model->hapus_laporan($id_laporan);
        redirect('admin/laporan','refresh');
    }
}
