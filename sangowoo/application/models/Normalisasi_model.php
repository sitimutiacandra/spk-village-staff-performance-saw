<?php 
class Normalisasi_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('normalisasi.id_normalisasi DESC');
		$Q = $this->db->get('normalisasi');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_normalisasi($id_normalisasi)
	{
		$this->db->where('id_normalisasi', $id_normalisasi);
		$data = $this->db->get("normalisasi")->row_array();
		return $data;
	}
	public function tambah_normalisasi($inputan)
    {
        $this->db->insert('normalisasi', $inputan);
    }
	public function ubah_normalisasi($inputan, $id_normalisasi)
	{
		$this->db->where('id_normalisasi', $id_normalisasi);
		$this->db->update('normalisasi', $inputan);
	}
	public function hapus_normalisasi($id_normalisasi)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_normalisasi($id_normalisasi);
		 	$this->db->where('id_normalisasi', $id_normalisasi);
		 	$this->db->delete('normalisasi');
	}
}
