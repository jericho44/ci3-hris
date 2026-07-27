<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Business_partner extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('business_partner/M_religion',          'm_religion');
        $this->load->model('business_partner/M_family_relation',   'm_family_relation');
        $this->load->model('business_partner/M_business_partner',  'm_business_partner');
        $this->load->model('business_partner/M_document_category', 'm_document_category');
    }

    public function index()
    {
        $data['controller_route']    = 'business_partner';
        $data['religions']           = $this->m_religion->get_all();
        $data['family_relations']    = $this->m_family_relation->get_all();
        $data['business_partners']   = $this->m_business_partner->get_all();
        $data['document_categories'] = $this->m_document_category->get_all();

        templates('business_partner_index', $data);
    }
}
