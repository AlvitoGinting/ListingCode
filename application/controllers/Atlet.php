<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Atlet extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('url', 'download'));

        if ($this->session->userdata('status') != "Atlet") {
            redirect(base_url("auth"));
        } else {

            $this->load->model('M_default');
            $this->load->helper('url');
        }
    }

    function index()
    {
        $data['title'] = 'Halaman Awal';
        $username = $this->session->userdata('nama');
        $kode_batch = $this->db->query("SELECT kode_batch FROM tb_atlet WHERE nik = ?", [$username])->row()->kode_batch ?? null;
        $data['keterangan'] = $this->db->query("SELECT keterangan FROM tb_batch WHERE kode_batch = ?", [$kode_batch])->row()->keterangan ?? null;
        $this->load->view('templates/sidebar-a', $data);
        $this->load->view('auth/dashboard-atlet', $data);
        $this->load->view('templates/footer');
    }

    function tabelBatch()
    {
        $data['title'] = 'Daftar Batch';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $this->load->view('templates/sidebar-a', $data);
        $this->load->view('atlet/tabelBatch', $data);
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
        $this->load->view('templates/sidebar-a', $data);
        $this->load->view('atlet/hasilSeleksi', $data);
        $this->load->view('templates/footer');
    }

    function inputPengalaman()
    {
        $config['upload_path']          = './assets/uploads';
        $config['allowed_types']        = 'pdf';
        $config['max_size']             = '1024';
        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('file')) {
            $this->session->set_flashdata('message', 'format file salah atau file terlalu besar');
            redirect('dashboard-a');
        } else {
            $file = $this->upload->data('file_name');
            $id = htmlspecialchars($this->input->post('id'));
            $nilai = htmlspecialchars($this->input->post('nilai'));
            $pengalaman = htmlspecialchars($this->input->post('pengalaman'));
            $prestasi = htmlspecialchars($this->input->post('prestasi'));
            $turnament = htmlspecialchars($this->input->post('turnament'));

            $data = $this->db->query("SELECT * from tb_atlet WHERE id = '$id'")->row_array();
            $w1 = $this->db->query('SELECT * FROM wp_regis LIMIT 1')->row_array();
            $w2 = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 1')->row_array();
            $w3 = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 2')->row_array();
            $w4 = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 3')->row_array();

            $pow1 = ($nilai + 0.001) ** $w1['weight'];
            $pow2 = ($pengalaman + 0.001) ** $w2['weight'];
            $pow3 = ($prestasi + 0.001) ** $w3['weight'];
            $pow4 = ($turnament + 0.001) ** $w4['weight'];

            $s = $pow1 * $pow2 * $pow3 * $pow4;

            $data = array(
                'nilai' => $nilai,
                'pengalaman' => $pengalaman,
                'prestasi' => $prestasi,
                'turnament' => $turnament,
                's' => $s,
                'file' => $file
            );
            $where = array(
                'id' => $id
            );

            $this->M_default->update($where, $data, 'tb_atlet');
            $this->session->set_flashdata('message', 'data telah disimpan');
            redirect('dashboard-a');
        }
    }
}
