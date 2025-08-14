<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pelatih extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('url', 'download'));

        if ($this->session->userdata('status') != "Pelatih") {
            redirect(base_url("auth"));
        } else {

            $this->load->model('M_default');
            $this->load->helper('url');
        }
    }

    function index()
    {
        $data['title'] = 'Halaman Awal';
        $this->load->view('templates/sidebar-p', $data);
        $this->load->view('auth/dashboard-pelatih', $data);
        $this->load->view('templates/footer');
    }


    function tabelAtlet()
    {
        $data['title'] = 'Daftar Atlet';
        $data['user'] = $this->db->query("SELECT * from tb_atlet WHERE status = 1")->result();
        $this->load->view('templates/sidebar-p', $data);
        $this->load->view('pelatih/tabelAtlet', $data);
        $this->load->view('templates/footer');
    }

    function dataSeleksi()
    {
        $data['title'] = 'Data Seleksi';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();

        if (!$get) {
            $this->load->view('templates/sidebar-p', $data);
            $this->load->view('pelatih/noBatch', $data);
            $this->load->view('templates/footer');
        } else {
            $data['nama_batch'] = $get['nama'];
            $data['keterangan'] = $get['keterangan'];
            $data['kode_batch'] = $get['kode_batch'];
            $kode_batch = $get['kode_batch'];
            $data['c1'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1')->row_array();
            $data['c2'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 1')->row_array();
            $data['c3'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 2')->row_array();
            $data['c4'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 3')->row_array();
            $data['c5'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 4')->row_array();
            $data['atlet'] = $this->db->query("SELECT * FROM tb_atlet WHERE status = 1 AND kode_batch = '$kode_batch' AND c1 = 0 AND c2 = 0 AND c3 = 0 AND c4 = 0 AND c5 = 0")->result();
            $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND s2 != 0 ORDER BY result DESC")->result();
            $this->load->view('templates/sidebar-p', $data);
            $this->load->view('pelatih/dataSeleksi', $data);
            $this->load->view('templates/footer');
        }
    }

    function delData($id)
    {
        $data = array(
            'c1' => 0,
            'c2' => 0,
            'c3' => 0,
            'c4' => 0,
            'c5' => 0,
            's2' => 0,
            'pg' => 0
        );

        $where = array('id' => $id);

        $this->M_default->update($where, $data, 'tb_atlet');
        $this->session->set_flashdata('message', 'data nilai telah dihapus');
        redirect('seleksi-p');
    }

    function addNilai()
    {
        $kode_batch = htmlspecialchars($this->input->post('kode_batch'));
        $id = htmlspecialchars($this->input->post('atlet'));
        $nilai_1 = htmlspecialchars($this->input->post('nilai_1'));
        $nilai_2 = htmlspecialchars($this->input->post('nilai_2'));
        $nilai_3 = htmlspecialchars($this->input->post('nilai_3'));
        $nilai_4 = htmlspecialchars($this->input->post('nilai_4'));
        $nilai_5 = htmlspecialchars($this->input->post('nilai_5'));

        $w1 = $this->db->query('SELECT * FROM tb_wp LIMIT 1')->row_array();
        $w2 = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 1')->row_array();
        $w3 = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 2')->row_array();
        $w4 = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 3')->row_array();
        $w5 = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 4')->row_array();

        $pow1 = $nilai_1 ** $w1['weight'];
        $pow2 = $nilai_2 ** $w2['weight'];
        $pow3 = $nilai_3 ** $w3['weight'];
        $pow4 = $nilai_4 ** $w4['weight'];
        $pow5 = $nilai_5 ** $w5['weight'];

        $s = $pow1 * $pow2 * $pow3 * $pow4 * $pow5;

        $data = array(
            'c1' => $nilai_1,
            'c2' => $nilai_2,
            'c3' => $nilai_3,
            'c4' => $nilai_4,
            'c5' => $nilai_5,
            's2' => $s
        );

        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');
        $this->session->set_flashdata('message', 'data nilai telah ditambahkan');
        redirect('seleksi-p');
    }

    function prosesWP($kode_batch)
    {
        $total = $this->db->select_sum('s')
            ->where('kode_batch', $kode_batch)
            ->get('tb_seleksi')
            ->row()
            ->s;

        $data = $this->db->select('id, s')->get('tb_seleksi')->result();

        foreach ($data as $row) {
            $result = $row->s / $total;

            $this->db->where('id', $row->id);
            $this->db->update('tb_seleksi', ['result' => $result]);
        }

        $this->session->set_flashdata('message', 'perhitungan selesai');
        redirect('seleksi-p');
    }
}
