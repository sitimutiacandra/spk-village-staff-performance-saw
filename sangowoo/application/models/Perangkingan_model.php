<?php 
class Perangkingan_model extends CI_Model {

	public function __construct()
    {
        parent::__construct();
        $this->load->database();   
    }
    function get_all(){
		$data = array();
		$this->db->select('*');
		$this->db->order_by('perangkingan.id_perangkingan DESC');
		$Q = $this->db->get('perangkingan');

		if ($Q->num_rows() > 0){
			foreach ($Q->result_array() as $row){
				$data[] = $row;
			}
		}

		$Q->free_result();
		return $data;
	}
	public function detail_perangkingan($id_perangkingan)
	{
		$this->db->where('id_perangkingan', $id_perangkingan);
		$data = $this->db->get("perangkingan")->row_array();
		return $data;
	}
	public function tambah_perangkingan($inputan)
    {
        $this->db->insert('perangkingan', $inputan);
    }
	public function ubah_perangkingan($inputan, $id_perangkingan)
	{
		$this->db->where('id_perangkingan', $id_perangkingan);
		$this->db->update('perangkingan', $inputan);
	}
	public function hapus_perangkingan($id_perangkingan)
	{
		//sebelum menghapus data di db maka menghapus file terlebih dahulu
		$data_lama = $this->detail_perangkingan($id_perangkingan);
		 	$this->db->where('id_perangkingan', $id_perangkingan);
		 	$this->db->delete('perangkingan');
	}
}
?>
