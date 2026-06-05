<?php 
class Kinerja_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('kinerja.id_kinerja DESC');
		$Q = $this->db->get('kinerja');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_kinerja($id_kinerja)
	{
		$this->db->where('id_kinerja', $id_kinerja);
		$data = $this->db->get("kinerja")->row_array();
		return $data;
	}
	public function tambah_kinerja($inputan)
    {
        $this->db->insert('kinerja', $inputan);
    }
	public function ubah_kinerja($inputan, $id_kinerja)
	{
		$this->db->where('id_kinerja', $id_kinerja);
		$this->db->update('kinerja', $inputan);
	}
	public function hapus_kinerja($id_kinerja)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_kinerja($id_kinerja);
		 	$this->db->where('id_kinerja', $id_kinerja);
		 	$this->db->delete('kinerja');
	}
}
