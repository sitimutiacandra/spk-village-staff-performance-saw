<?php 
class User_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('user.id_user DESC');
		$Q = $this->db->get('user');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_user($id_user)
	{
		$this->db->where('id_user', $id_user);
		$data = $this->db->get("user")->row_array();
		return $data;
	}
	public function tambah_user($inputan)
    {
        $this->db->insert('user', $inputan);
    }
	public function ubah_user($inputan, $id_user)
	{
		$this->db->where('id_user', $id_user);
		$this->db->update('user', $inputan);
	}
	public function hapus_user($id_user)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_user($id_user);
		 	$this->db->where('id_user', $id_user);
		 	$this->db->delete('user');
	}
}