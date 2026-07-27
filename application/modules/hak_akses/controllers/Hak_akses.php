<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Hak_akses extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->require_login();

        $this->load->model('M_role', 'm_role');
        $this->load->model('M_item', 'm_item');
        $this->load->model('M_role_item', 'm_role_item');
        $this->db_tds = $this->load->database('db_tds', TRUE);
    }

    public function index()
    {
        $data['controller_route'] = 'hak_akses';
        $data['roles']            = $this->m_role->get_all();
        $data['items']            = $this->m_item->get_all_active();

        templates('hak_akses_index', $data);
    }

    // =========================================================================
    // Roles CRUD
    // =========================================================================

    public function create_role()
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Role harus diisi.');
            redirect('hak_akses');
            return;
        }

        $this->m_role->create([
            'name' => $name,
            'description' => $description,
            'status' => '1',
            'created_by' => $this->session->userdata('user_id')
        ]);

        $this->session->set_flashdata('success', 'Role baru berhasil ditambahkan.');
        redirect('hak_akses');
    }

    public function update_role($id)
    {
        $name = $this->input->post('name');
        $description = $this->input->post('description');

        if (empty($name)) {
            $this->session->set_flashdata('error', 'Nama Role harus diisi.');
            redirect('hak_akses');
            return;
        }

        $sql = "UPDATE roles SET name = ?, description = ? WHERE id = ?";
        $this->db_tds->query($sql, [$name, $description, (int)$id]);

        $this->session->set_flashdata('success', 'Role berhasil diperbarui.');
        redirect('hak_akses');
    }

    public function delete_role($id)
    {
        $sql = "UPDATE roles SET status = '0' WHERE id = ?";
        $this->db_tds->query($sql, [(int)$id]);

        $this->session->set_flashdata('success', 'Role berhasil dinonaktifkan.');
        redirect('hak_akses');
    }

    // =========================================================================
    // Items CRUD
    // =========================================================================

    public function create_item()
    {
        $name = $this->input->post('name');
        $controller = $this->input->post('controller');
        $alias = $this->input->post('alias');
        $icon = $this->input->post('icon') ?: 'bi bi-app';
        $type = $this->input->post('type') ?: 1;

        if (empty($name) || empty($controller)) {
            $this->session->set_flashdata('error', 'Nama dan Route Controller harus diisi.');
            redirect('hak_akses?tab=item');
            return;
        }

        $sql = "INSERT INTO items (name, controller, method, alias, type, is_menu, icon, status) 
                VALUES (?, ?, 'index', ?, ?, '1', ?, 'A')";
        $this->db_tds->query($sql, [$name, $controller, $alias ?: $name, (int)$type, $icon]);

        $this->session->set_flashdata('success', 'Menu/Item baru berhasil ditambahkan.');
        redirect('hak_akses?tab=item');
    }

    public function update_item($id)
    {
        $name = $this->input->post('name');
        $controller = $this->input->post('controller');
        $alias = $this->input->post('alias');
        $icon = $this->input->post('icon') ?: 'bi bi-app';
        $type = $this->input->post('type') ?: 1;

        if (empty($name) || empty($controller)) {
            $this->session->set_flashdata('error', 'Nama dan Route Controller harus diisi.');
            redirect('hak_akses?tab=item');
            return;
        }

        $sql = "UPDATE items SET name = ?, controller = ?, alias = ?, icon = ?, type = ? WHERE id = ?";
        $this->db_tds->query($sql, [$name, $controller, $alias ?: $name, $icon, (int)$type, (int)$id]);

        $this->session->set_flashdata('success', 'Menu/Item berhasil diperbarui.');
        redirect('hak_akses?tab=item');
    }

    public function delete_item($id)
    {
        $sql = "UPDATE items SET status = 'I' WHERE id = ?";
        $this->db_tds->query($sql, [(int)$id]);

        $this->session->set_flashdata('success', 'Menu/Item berhasil dinonaktifkan.');
        redirect('hak_akses?tab=item');
    }

    // =========================================================================
    // Access Matrix AJAX Ends
    // =========================================================================

    public function get_role_permissions($role_id)
    {
        $permissions = $this->m_role_item->get_permissions_by_role($role_id);
        
        $output = [];
        foreach ($permissions as $p) {
            $output[$p['item_id']] = [
                'is_select' => (int) $p['is_select'],
                'is_create' => (int) $p['is_create'],
                'is_update' => (int) $p['is_update'],
                'is_delete' => (int) $p['is_delete'],
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($output);
        exit;
    }

    public function update_matrix()
    {
        $role_id = (int) $this->input->post('role_id');
        $item_id = (int) $this->input->post('item_id');
        $field   = $this->input->post('field'); // is_select, is_create, is_update, is_delete
        $val     = (int) $this->input->post('val');

        if (empty($role_id) || empty($item_id) || !in_array($field, ['is_select', 'is_create', 'is_update', 'is_delete'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Parameter tidak valid']);
            exit;
        }

        // Cek apakah data mapping sudah ada
        $check_sql = "SELECT role_id FROM role_items WHERE role_id = ? AND item_id = ? LIMIT 1";
        $row = $this->db_tds->query($check_sql, [$role_id, $item_id])->row_array();

        if ($row) {
            $sql = "UPDATE role_items SET {$field} = ? WHERE role_id = ? AND item_id = ?";
            $this->db_tds->query($sql, [$val, $role_id, $item_id]);
        } else {
            $sql = "INSERT INTO role_items (role_id, item_id, {$field}) VALUES (?, ?, ?)";
            $this->db_tds->query($sql, [$role_id, $item_id, $val]);
        }

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Hak akses berhasil diperbarui']);
        exit;
    }
}
