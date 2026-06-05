<?php 
class Staff_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('staff.id_staff DESC');
		$Q = $this->db->get('staff');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_staff($id_staff)
	{
		$this->db->where('id_staff', $id_staff);
		$data = $this->db->get("staff")->row_array();
		return $data;
	}
	public function tambah_staff($inputan)
    {
        $this->db->insert('staff', $inputan);
    }
	public function ubah_staff($inputan, $id_staff)
	{
		$this->db->where('id_staff', $id_staff);
		$this->db->update('staff', $inputan);
	}
	public function hapus_staff($id_staff)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_staff($id_staff);
		 	$this->db->where('id_staff', $id_staff);
		 	$this->db->delete('staff');
	}
} 
