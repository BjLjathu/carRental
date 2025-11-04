<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Collection_model');
    }

    public function index()
    {
        $data['collections'] = $this->Collection_model->get_all_collections();
        $this->load->view('component/header', $data);
        $this->load->view('home', $data);
        $this->load->view('component/footer', $data);
    }
        public function mercedes_benz_g63()
        {
            $this->load->helper('url');
            $this->load->view('component/header');
            $this->load->view('car/mercedes_benz_g63');
            $this->load->view('component/footer');

           

        }



    public function porsche_911_carrera()
    {
        $this->load->helper('url');
        $this->load->view('component/header');
        $this->load->view('car/porsche_911_carrera');
        $this->load->view('component/footer');
    }
}
