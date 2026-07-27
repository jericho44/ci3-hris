<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('business_partner/M_religion',          'm_religion');
        $this->load->model('business_partner/M_family_relation',   'm_family_relation');
        $this->load->model('business_partner/M_business_partner',  'm_business_partner');
        $this->load->model('business_partner/M_document_category', 'm_document_category');

        $this->load->library('ReligionResource');
        $this->load->library('FamilyRelationResource');
        $this->load->library('BusinessPartnerResource');
        $this->load->library('DocumentCategoryResource');
    }

    /**
     * GET /business_partner/api/religions
     */
    public function religions()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_religion->get_all($limit, $offset);
        return $this->json(true, 'Success', ReligionResource::collection($data));
    }

    /**
     * GET /business_partner/api/family-relations
     */
    public function family_relations()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_family_relation->get_all($limit, $offset);
        return $this->json(true, 'Success', FamilyRelationResource::collection($data));
    }

    /**
     * GET /business_partner/api/business-partners
     */
    public function business_partners()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 500);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_business_partner->get_all($limit, $offset);
        return $this->json(true, 'Success', BusinessPartnerResource::collection($data));
    }

    /**
     * GET /business_partner/api/document-categories
     */
    public function document_categories()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 100);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $data   = $this->m_document_category->get_all($limit, $offset);
        return $this->json(true, 'Success', DocumentCategoryResource::collection($data));
    }
}
