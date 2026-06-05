<?php 
class Perhitungan_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('perhitungan.id_perhitungan DESC');
		$Q = $this->db->get('perhitungan');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_perhitungan($id_perhitungan)
	{
		$this->db->where('id_perhitungan', $id_perhitungan);
		$data = $this->db->get("perhitungan")->row_array();
		return $data;
	}
	public function tambah_perhitungan($inputan)
    {
        $this->db->insert('perhitungan', $inputan);
    }
	public function ubah_perhitungan($inputan, $id_perhitungan)
	{
		$this->db->where('id_perhitungan', $id_perhitungan);
		$this->db->update('perhitungan', $inputan);
	}
	public function hapus_perhitungan($id_perhitungan)
	{
		$this->db->where('id_perhitungan', $id_perhitungan);
		$this->db->delete('perhitungan');
	}
} 

