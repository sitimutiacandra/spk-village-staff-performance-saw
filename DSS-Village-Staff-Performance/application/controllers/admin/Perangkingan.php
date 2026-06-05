<?php 
class Perangkingan extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Perangkingan_model');

        if($this->session->userdata("username") == "") {
            redirect("login", "refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
        }
    }

    public function index()
    {
        $this->load->model('Perangkingan_model');
        
        $data['title'] = "Perangkingan";
        $data['sub_title'] = "Daftar Perangkingan";

        $data['hasil']=$this->Perangkingan_model->get_all();

       
        $tmp['contents'] = $this->load->view('admin/perangkingan/perangkingan_view', $data, TRUE);
        $this->load->view('admin/layout/template', $tmp);
        
    }
    //tambah
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Perangkingan_model');
            $this->Perangkingan_model->tambah_perangkingan($inputan);
            redirect('admin/perangkingan', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/perangkingan/perangkingan_add');
        $this->load->view('admin/layout/footer');
    }
    //ubah
    public function edit($id_perangkingan)
    {
        $this->load->model("Perangkingan_model");
        $data['perangkingan'] = $this->Perangkingan_model->detail_perangkingan($id_perangkingan);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Perangkingan_model->ubah_perangkingan($inputan, $id_perangkingan);
            redirect('admin/perangkingan', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/perangkingan/perangkingan_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    //hapus
    public function delete($id_perangkingan)
    {
        $this->load->model('Perangkingan_model');
        $this->Perangkingan_model->hapus_perangkingan($id_perangkingan);
        redirect('admin/perangkingan','refresh');
    }
}
