<?php 
class Staff extends CI_Controller {

    public function __construct()
    {
        parent::__construct();

        // Mengecek apakah user sudah login atau belum
        if($this->session->userdata("username") == "") {
            redirect("login","refresh");
            $this->session->set_flashdata('msg', "Access Denied !");
        }
    }

    public function index()
    {
        $this->load->model('Staff_model');
        
        $data['title'] = "Staff";
        $data['sub_title'] = "Daftar Staff";

        $data['hasil']=$this->Staff_model->get_all();


        $tmp['contents'] = $this->load->view('admin/staff/staff_view',$data, TRUE);
        $this->load->view('admin/layout/template',$tmp);
        
    }
    
    // Tambah staff
    public function add()
    {
        $inputan = $this->input->post();
        if ($inputan) {
            $this->load->model('Staff_model');
            $this->Staff_model->tambah_staff($inputan);
            redirect('admin/staff','refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/staff/staff_add');
        $this->load->view('admin/layout/footer');
    }
    
    // Ubah staff
    public function edit($id_staff)
    {
        $this->load->model("Staff_model");
        $data['staff'] = $this->Staff_model->detail_staff($id_staff);
        $inputan = $this->input->post();
        if ($inputan) {
            $this->Staff_model->ubah_staff($inputan, $id_staff);
            redirect('admin/staff', 'refresh');
        }
        $this->load->view('admin/layout/header');
        $this->load->view('admin/staff/staff_edit', $data);
        $this->load->view('admin/layout/footer');
    }
    
    // Hapus staff
    public function delete($id_staff)
    {
        $this->load->model('Staff_model');
        $this->Staff_model->hapus_staff($id_staff);
        redirect('admin/staff','refresh');
    }
}
