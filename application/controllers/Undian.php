<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Undian extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Undian_model');
    }

    public function index()
    {
        $this->load->view('undian/index');
    }

    public function get_data()
    {
        $data = $this->Undian_model->get_peserta_undian();
        
        if (empty($data)) {
            $data = [
                ['name' => 'Data Kosong 1'],
                ['name' => 'Data Kosong 2'],
                ['name' => 'Data Kosong 3']
            ];
        }

        $this->output
             ->set_content_type('application/json')
             ->set_output(json_encode($data));
    }
}