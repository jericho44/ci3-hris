<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Kompensasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('kompensasi/M_compensation_type', 'm_compensation_type');
        $this->load->model('kompensasi/M_award_type', 'm_award_type');
    }

    public function index()
    {
        $data['controller_route']   = 'kompensasi';
        $data['compensation_types'] = $this->m_compensation_type->get_all();
        $data['award_types']        = $this->m_award_type->get_all();

        templates('kompensasi_index', $data);
    }

    // =========================================================================
    // Jenis Kompensasi CRUD
    // =========================================================================

    public function create_compensation()
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Jenis Kompensasi harus diisi.');
            redirect('kompensasi');
            return;
        }

        $this->m_compensation_type->create([
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'created_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Jenis Kompensasi berhasil ditambahkan.');
        redirect('kompensasi');
    }

    public function update_compensation($uuid)
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Jenis Kompensasi harus diisi.');
            redirect('kompensasi');
            return;
        }

        $this->m_compensation_type->update($uuid, [
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'updated_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Jenis Kompensasi berhasil diperbarui.');
        redirect('kompensasi');
    }

    public function delete_compensation($uuid)
    {
        $this->m_compensation_type->delete($uuid, $this->session->userdata('username'));
        $this->session->set_flashdata('success', 'Jenis Kompensasi berhasil dihapus.');
        redirect('kompensasi');
    }

    // =========================================================================
    // Jenis Penghargaan CRUD
    // =========================================================================

    public function create_award()
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Jenis Penghargaan harus diisi.');
            redirect('kompensasi?tab=award');
            return;
        }

        $this->m_award_type->create([
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'created_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Jenis Penghargaan berhasil ditambahkan.');
        redirect('kompensasi?tab=award');
    }

    public function update_award($uuid)
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Jenis Penghargaan harus diisi.');
            redirect('kompensasi?tab=award');
            return;
        }

        $this->m_award_type->update($uuid, [
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'updated_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Jenis Penghargaan berhasil diperbarui.');
        redirect('kompensasi?tab=award');
    }

    public function delete_award($uuid)
    {
        $this->m_award_type->delete($uuid, $this->session->userdata('username'));
        $this->session->set_flashdata('success', 'Jenis Penghargaan berhasil dihapus.');
        redirect('kompensasi?tab=award');
    }
}
