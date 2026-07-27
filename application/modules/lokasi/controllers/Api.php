<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Require base controller
require_once APPPATH . 'core/API_Controller.php';

class Api extends API_Controller
{
    public function __construct()
    {
        parent::__construct();

        // Load models
        $this->load->model('lokasi/M_country',       'm_country');
        $this->load->model('lokasi/M_province',      'm_province');
        $this->load->model('lokasi/M_city',          'm_city');
        $this->load->model('lokasi/M_district',      'm_district');
        $this->load->model('lokasi/M_subdistrict',   'm_subdistrict');
        $this->load->model('lokasi/M_work_location', 'm_work_location');
        $this->load->model('lokasi/M_tax_office',    'm_tax_office');

        // Load local resources
        $this->load->library('CountryResource');
        $this->load->library('ProvinceResource');
        $this->load->library('CityResource');
        $this->load->library('DistrictResource');
        $this->load->library('SubdistrictResource');
        $this->load->library('WorkLocationResource');
        $this->load->library('TaxOfficeResource');
    }

    /**
     * GET /lokasi/api/countries
     */
    public function countries()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 500);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_country->get_all($limit, $offset);
        return $this->json(true, 'Success', CountryResource::collection($data));
    }

    /**
     * GET /lokasi/api/provinces
     */
    public function provinces()
    {
        $limit     = (int) ($this->input->get('limit')     ?? 500);
        $offset    = (int) ($this->input->get('offset')    ?? 0);
        $negara    = $this->input->get('kode_negara');

        if ($negara) {
            $data = $this->m_province->get_by_negara($negara);
        } else {
            $data = $this->m_province->get_all($limit, $offset);
        }

        return $this->json(true, 'Success', ProvinceResource::collection($data));
    }

    /**
     * GET /lokasi/api/cities
     */
    public function cities()
    {
        $limit    = (int) ($this->input->get('limit')    ?? 1000);
        $offset   = (int) ($this->input->get('offset')   ?? 0);
        $provinsi = $this->input->get('kode_provinsi');

        if ($provinsi) {
            $data = $this->m_city->get_by_provinsi($provinsi);
        } else {
            $data = $this->m_city->get_all($limit, $offset);
        }

        return $this->json(true, 'Success', CityResource::collection($data));
    }

    /**
     * GET /lokasi/api/districts
     */
    public function districts()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 1000);
        $offset = (int) ($this->input->get('offset') ?? 0);
        $kota   = $this->input->get('kode_kota');

        if ($kota) {
            $data = $this->m_district->get_by_kota($kota);
        } else {
            $data = $this->m_district->get_all($limit, $offset);
        }

        return $this->json(true, 'Success', DistrictResource::collection($data));
    }

    /**
     * GET /lokasi/api/subdistricts
     */
    public function subdistricts()
    {
        $limit      = (int) ($this->input->get('limit')      ?? 1000);
        $offset     = (int) ($this->input->get('offset')     ?? 0);
        $kecamatan  = $this->input->get('kode_kecamatan');

        if ($kecamatan) {
            $data = $this->m_subdistrict->get_by_kecamatan($kecamatan);
        } else {
            $data = $this->m_subdistrict->get_all($limit, $offset);
        }

        return $this->json(true, 'Success', SubdistrictResource::collection($data));
    }

    /**
     * GET /lokasi/api/work-locations
     */
    public function work_locations()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 500);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_work_location->get_all($limit, $offset);
        return $this->json(true, 'Success', WorkLocationResource::collection($data));
    }

    /**
     * GET /lokasi/api/tax-offices
     */
    public function tax_offices()
    {
        $limit  = (int) ($this->input->get('limit')  ?? 500);
        $offset = (int) ($this->input->get('offset') ?? 0);

        $data = $this->m_tax_office->get_all($limit, $offset);
        return $this->json(true, 'Success', TaxOfficeResource::collection($data));
    }
}
