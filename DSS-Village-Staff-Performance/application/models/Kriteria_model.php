<?php 
class Kriteria_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('kriteria.id_kriteria DESC');
		$Q = $this->db->get('kriteria');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_kriteria($id_kriteria)
	{
		$this->db->where('id_kriteria', $id_kriteria);
		$data = $this->db->get("kriteria")->row_array();
		return $data;
	}
	public function tambah_kriteria($inputan)
    {
        $this->db->insert('kriteria', $inputan);
    }
	public function ubah_kriteria($inputan, $id_kriteria)
	{
		$this->db->where('id_kriteria', $id_kriteria);
		$this->db->update('kriteria', $inputan);
	}
	public function hapus_kriteria($id_kriteria)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_kriteria($id_kriteria);
		 	$this->db->where('id_kriteria', $id_kriteria);
		 	$this->db->delete('kriteria');
	}
}
