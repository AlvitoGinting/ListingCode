<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Manager extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('url', 'download'));

        if ($this->session->userdata('status') != "Manager") {
            redirect(base_url("auth"));
        } else {

            $this->load->model('M_default');
            $this->load->helper('url');
        }
    }

    function index()
    {
        $data['title'] = 'Halaman Awal';
        $this->load->view('templates/sidebar-m', $data);
        $this->load->view('auth/dashboard-manager', $data);
        $this->load->view('templates/footer');
    }

    function daftarPelatih()
    {
        $data['title'] = 'Daftar Pelatih';
        $data['user'] = $this->M_default->get_order('tb_pelatih', 'np', 'DESC')->result();
        $this->load->view('templates/sidebar-m', $data);
        $this->load->view('manager/tabelPelatih', $data);
        $this->load->view('templates/footer');
    }

    function tabelAtlet()
    {
        $data['title'] = 'Daftar Atlet';
        $data['user'] = $this->db->query("SELECT * from tb_atlet WHERE status = 1")->result();
        $this->load->view('templates/sidebar-m', $data);
        $this->load->view('manager/tabelAtlet', $data);
        $this->load->view('templates/footer');
    }

    function tabelBatch()
    {
        $data['title'] = 'Daftar Batch';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $this->load->view('templates/sidebar-m', $data);
        $this->load->view('manager/tabelBatch', $data);
        $this->load->view('templates/footer');
    }

    function hasilBatch($kode_batch)
    {
        $data['title'] = 'Hasil Seleksi';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $get = $this->db->query("SELECT * FROM tb_batch WHERE kode_batch = '$kode_batch' ")->row_array();

        $data['nama_batch'] = $get['nama'];
        $data['keterangan'] = $get['keterangan'];
        $data['kode_batch'] = $kode_batch;
        $data['c1'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1')->row_array();
        $data['c2'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 1')->row_array();
        $data['c3'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 2')->row_array();
        $data['c4'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 3')->row_array();
        $data['c5'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 4')->row_array();
        $data['atlet'] = $this->db->query('SELECT * FROM tb_atlet')->result();
        $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND result2 != 0 AND pg = 1 ORDER BY result2 DESC")->result();
        $this->load->view('templates/sidebar-m', $data);
        $this->load->view('manager/hasilSeleksi', $data);
        $this->load->view('templates/footer');
    }
}
