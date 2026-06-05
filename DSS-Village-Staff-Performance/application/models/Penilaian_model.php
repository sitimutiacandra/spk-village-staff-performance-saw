<?php 
class Penilaian_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('penilaian.id_penilaian DESC');
		$Q = $this->db->get('penilaian');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_penilaian($id_penilaian)
	{
		$this->db->where('id_penilaian', $id_penilaian);
		$data = $this->db->get("penilaian")->row_array();
		return $data;
	}
	public function tambah_penilaian($inputan)
    {
        $this->db->insert('penilaian', $inputan);
    }
	public function ubah_penilaian($inputan, $id_penilaian)
	{
		$this->db->where('id_penilaian', $id_penilaian);
		$this->db->update('penilaian', $inputan);
	}
	public function hapus_penilaian($id_penilaian)
	{
		$this->db->where('id_penilaian', $id_penilaian);
		$this->db->delete('penilaian');
	}
} 

