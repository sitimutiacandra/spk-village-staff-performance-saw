<?php 
class Laporan_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('laporan.id_laporan DESC');
		$Q = $this->db->get('laporan');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_laporan($id_laporan)
	{
		$this->db->where('id_laporan', $id_laporan);
		$data = $this->db->get("laporan")->row_array();
		return $data;
	}
	public function tambah_laporan($inputan)
    {
        $this->db->insert('laporan', $inputan);
    }
	public function ubah_laporan($inputan, $id_laporan)
	{
		$this->db->where('id_laporan', $id_laporan);
		$this->db->update('laporan', $inputan);
	}
	public function hapus_laporan($id_laporan)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_laporan($id_laporan);
		 	$this->db->where('id_laporan', $id_laporan);
		 	$this->db->delete('laporan');
	}
}
