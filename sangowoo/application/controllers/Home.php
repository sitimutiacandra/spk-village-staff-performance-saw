<?php 

class Home extends CI_Controller {

    public function index()
    {
        $tmp['bg_type'] = 'header-transparent';
        $tmp['contents'] = $this->load->view('front/home/index', NULL, TRUE);
        $this->load->view('front/layout/template', $tmp);
    }
    
}