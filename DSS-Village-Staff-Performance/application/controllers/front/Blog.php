<?php 

class Blog extends CI_Controller {
    
    public function index() 
    {
        $tmp['bg_type'] = '';
        $tmp['contents'] = $this->load->view('front/blog/blog.html', NULL, TRUE);
        $this->load->view('front/layout/template', $tmp);
    }
}