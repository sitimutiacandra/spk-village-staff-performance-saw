<?php 
class Bobot_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('bobot.id_bobot DESC');
		$Q = $this->db->get('bobot');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_bobot($id_bobot)
	{
		$this->db->where('id_bobot', $id_bobot);
		$data = $this->db->get("bobot")->row_array();
		return $data;
	}
	public function tambah_bobot($inputan)
    {
        $this->db->insert('bobot', $inputan);
    }
	public function ubah_bobot($inputan, $id_bobot)
	{
		$this->db->where('id_bobot', $id_bobot);
		$this->db->update('bobot', $inputan);
	}
	public function hapus_bobot($id_bobot)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_bobot($id_bobot);
		 	$this->db->where('id_bobot', $id_bobot);
		 	$this->db->delete('bobot');
	}
}
