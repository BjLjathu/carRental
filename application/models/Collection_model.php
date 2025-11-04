<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[\AllowDynamicProperties]
class Collection_model extends CI_Model {

    public function __construct()
    {
        parent::__construct();
        // $this->load->database(); // optional if autoloaded
    }

    public function get_all_collections()
    {
        // Example query
        $query = $this->db->get('collections'); // 'collections' is your DB table
        return $query->result();
    }
}
