<?php

class Auth extends CI_Controller
{

  function __construct()
  {
    parent::__construct();
    $this->load->model('m_default');
    $this->load->library('session');
  }

  function index()
  {
    if ($this->session->userdata('status') != "") {
      redirect(base_url("dashboard"));
    }

    $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();
    $data['batch'] = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();

    if (!$get) {
      $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();
      if ($get) {
        $kode_batch = $get['kode_batch'];
      } else {
        $kode_batch = 0;
      }
      $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND  status = 1 ORDER BY result DESC")->result();
      $data['kode_batch'] = "";
      $data['keterangan'] = "";
      $this->load->view('auth/login', $data);
    } else {
      $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();
      $kode_batch = $get['kode_batch'];
      $kuota = $get['kuota'];
      $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND  status = 1 ORDER BY result DESC LIMIT $kuota")->result();
      $data['kode_batch'] = $get['kode_batch'];
      $data['keterangan'] = $get['keterangan'];
      $this->load->view('auth/login', $data);
    }
  }

  function verification()
  {
    if ($this->session->userdata('status') != "") {
      redirect(base_url("dashboard"));
    }
    $username = htmlspecialchars($this->input->post('username'));
    $password = htmlspecialchars($this->input->post('password'));
    $where = array(
      'username' => $username
    );

    $cek = $this->m_default->cek_login('user', $where)->row_array();
    if ($cek) {
      if (password_verify($password, $cek['password'])) {
        if ($cek['level'] == 'Administrator') {
          $data_session = array(
            'nama' => $username,
            'status' => "Administrator"
          );

          $this->session->set_userdata($data_session);
          $this->session->set_flashdata('message', 'verifikasi data sukses, selamat datang Administrator');
          redirect(base_url("dashboard"));
        } else if ($cek['level'] == 'Pelatih') {
          $data_session = array(
            'nama' => $username,
            'status' => "Pelatih"
          );

          $this->session->set_userdata($data_session);
          $this->session->set_flashdata('message', 'verifikasi data sukses, selamat datang Coach');
          redirect(base_url("dashboard-p"));
        } else if ($cek['level'] == 'Manager') {
          $data_session = array(
            'nama' => $username,
            'status' => "Manager"
          );

          $this->session->set_userdata($data_session);
          $this->session->set_flashdata('message', 'verifikasi data sukses, selamat datang Manager');
          redirect(base_url("dashboard-m"));
        } else {
          $data_session = array(
            'nama' => $username,
            'status' => "Atlet"
          );

          $this->session->set_userdata($data_session);
          $this->session->set_flashdata('message', 'verifikasi data sukses, selamat datang Calon Atlet');
          redirect(base_url("dashboard-a"));
        }
      } else {

        $this->session->set_flashdata('message', 'Gagal mem-verifikasi data, cek kembali username dan password anda');
        redirect(base_url('/'));
      }
    } else {
      $this->session->set_flashdata('message', 'Gagal mem-verifikasi data, cek kembali username dan password anda');
      redirect(base_url('/'));
    }
  }

  function register()
  {
    $nik = htmlspecialchars($this->input->post('nik'));
    $nama = htmlspecialchars($this->input->post('nama'));
    $tpt_lahir = htmlspecialchars($this->input->post('tpt_lahir'));
    $tgl_lahir = htmlspecialchars($this->input->post('tgl_lahir'));
    $telp = htmlspecialchars($this->input->post('telp'));
    $alamat = htmlspecialchars($this->input->post('alamat'));
    $jk = htmlspecialchars($this->input->post('jk'));
    $kelas = htmlspecialchars($this->input->post('kelas'));
    $nilai = htmlspecialchars($this->input->post('nilai'));
    $pengalaman = htmlspecialchars($this->input->post('pengalaman'));
    $prestasi = htmlspecialchars($this->input->post('prestasi'));
    $turnament = htmlspecialchars($this->input->post('turnament'));

    $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();
    $kode_batch = $get['kode_batch'];

    $this->db->query("
    INSERT INTO tb_atlet (nik, nama, tpt_lahir, tgl_lahir, telp, jk, kelas,  kode_batch, valid, status, file)
    VALUES ('$nik', '$nama', '$tpt_lahir', '$tgl_lahir', '$telp', '$jk', '$kelas','$kode_batch', 0, 0, 'no_files.pdf')
    ");
    $this->session->set_flashdata('success', 'data registrasi berhasil masuk, mohon untuk menunggu hasil seleksi registrasi untuk ke tahap selanjutnya');
    redirect('auth');
  }

  function logout()
  {
    $this->session->sess_destroy();
    redirect(base_url('auth'));
  }

  function info()
  {
    phpinfo();
  }
}
