<?php 
class Perhitungan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perhitungan_model');

        if($this->session->userdata("username") == "") {
            redirect("login", "refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
        }
    }

    public function index()
    {
        $this->load->model('Perhitungan_model');
        
        $data['title'] = "Perhitungan";
        $data['sub_title'] = "Daftar Perhitungan";

        $data['hasil']=$this->Perhitungan_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/perhitungan/perhitungan_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Perhitungan_model');
            $this->Perhitungan_model->tambah_perhitungan($inputan);
            redirect('admin/perhitungan', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/perhitungan/perhitungan_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_perhitungan)
    {
        $this->load->model("Perhitungan_model");
        $data['perhitungan'] = $this->Perhitungan_model->detail_perhitungan($id_perhitungan);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Perhitungan_model->ubah_perhitungan($inputan, $id_perhitungan);
            redirect('admin/perhitungan', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/perhitungan/perhitungan_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_perhitungan)
    {
        $this->load->model('Perhitungan_model');
        $this->Perhitungan_model->hapus_perhitungan($id_perhitungan);
        redirect('admin/perhitungan','refresh');
    }
}
