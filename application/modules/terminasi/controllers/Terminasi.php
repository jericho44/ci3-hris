<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Terminasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('terminasi/M_termination_type', 'm_termination_type');
        $this->load->model('terminasi/M_termination_reason', 'm_termination_reason');
    }

    public function index()
    {
        $data['controller_route']  = 'terminasi';
        $data['termination_types'] = $this->m_termination_type->get_all();
        $data['termination_reasons'] = $this->m_termination_reason->get_all();

        templates('terminasi_index', $data);
    }

    // =========================================================================
    // Jenis Terminasi (Types) CRUD
    // =========================================================================

    public function create_type()
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Jenis Terminasi harus diisi.');
            redirect('terminasi');
            return;
        }

        $this->m_termination_type->create([
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'created_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Jenis Terminasi berhasil ditambahkan.');
        redirect('terminasi');
    }

    public function update_type($uuid)
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Jenis Terminasi harus diisi.');
            redirect('terminasi');
            return;
        }

        $this->m_termination_type->update($uuid, [
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'updated_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Jenis Terminasi berhasil diperbarui.');
        redirect('terminasi');
    }

    public function delete_type($uuid)
    {
        $this->m_termination_type->delete($uuid, $this->session->userdata('username'));
        $this->session->set_flashdata('success', 'Jenis Terminasi berhasil dihapus.');
        redirect('terminasi');
    }

    // =========================================================================
    // Alasan Terminasi (Reasons) CRUD
    // =========================================================================

    public function create_reason()
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Alasan Terminasi harus diisi.');
            redirect('terminasi?tab=reason');
            return;
        }

        $this->m_termination_reason->create([
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'created_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Alasan Terminasi berhasil ditambahkan.');
        redirect('terminasi?tab=reason');
    }

    public function update_reason($uuid)
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Alasan Terminasi harus diisi.');
            redirect('terminasi?tab=reason');
            return;
        }

        $this->m_termination_reason->update($uuid, [
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'updated_by' => $this->session->userdata('username')
        ]);

        $this->session->set_flashdata('success', 'Alasan Terminasi berhasil diperbarui.');
        redirect('terminasi?tab=reason');
    }

    public function delete_reason($uuid)
    {
        $this->m_termination_reason->delete($uuid, $this->session->userdata('username'));
        $this->session->set_flashdata('success', 'Alasan Terminasi berhasil dihapus.');
        redirect('terminasi?tab=reason');
    }
}
