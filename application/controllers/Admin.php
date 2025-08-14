<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper(array('url', 'download'));

        if ($this->session->userdata('status') != "Administrator") {
            redirect(base_url("auth"));
        } else {

            $this->load->model('M_default');
            $this->load->helper('url');
        }
    }

    function index()
    {
        $data['title'] = 'Halaman Awal';
        $this->load->view('templates/sidebar', $data);
        $this->load->view('auth/dashboard-admin', $data);
        $this->load->view('templates/footer');
    }

    function change_password()
    {
        $id = $this->input->post('id');
        $pw_lama = $this->input->post('pw_lama');
        $pw_baru = $this->input->post('pw_baru');
        $pw_baru2 = $this->input->post('pw_baru2');
        $username = $this->session->userdata('nama');

        $where2 = array(
            'id' => $id
        );

        $get_pw = $this->db->get_where('user', ['username' => $username])->row_array();
        $pw = $get_pw['password'];
        if (password_verify($pw_lama, $pw)) {
            if ($pw_baru == $pw_baru2) {
                $data = array(
                    'password' => password_hash($this->input->post('pw_baru'), PASSWORD_DEFAULT),
                );
                $this->M_default->update($where2, $data, 'user');
                $this->session->set_flashdata('message', 'data telah diperbarui');
                redirect('dashboard');
            } else {
                $this->session->set_flashdata('message', 'data tidak sesuai, cek kembali password anda');
                redirect('dashboard');
            }
        } else {
            $this->session->set_flashdata('message', 'data tidak sesuai, cek kembali password anda');
            redirect('dashboard');
        }
    }

    function daftarPelatih()
    {
        $data['title'] = 'Daftar Pelatih';
        $data['user'] = $this->M_default->get_order('tb_pelatih', 'np', 'DESC')->result();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/tabelPelatih', $data);
        $this->load->view('templates/footer');
    }

    function addPelatih()
    {
        $np = htmlspecialchars($this->input->post('np'));
        $nama = htmlspecialchars($this->input->post('nama'));
        $tpt_lahir = htmlspecialchars($this->input->post('tpt_lahir'));
        $tgl_lahir = htmlspecialchars($this->input->post('tgl_lahir'));
        $alamat = htmlspecialchars($this->input->post('alamat'));
        $telp = htmlspecialchars($this->input->post('telp'));

        $data = array(
            'np' => $np,
            'nama' => $nama,
            'tpt_lahir' => $tpt_lahir,
            'tgl_lahir' => $tgl_lahir,
            'alamat' => $alamat,
            'telp' => $telp
        );

        $data2 = array(
            'username' => $np,
            'password' => password_hash($np, PASSWORD_DEFAULT),
            'nama' => $nama,
            'level' => "Pelatih"
        );

        $this->M_default->input($data, 'tb_pelatih');
        $this->M_default->input($data2, 'user');
        $this->session->set_flashdata('message', 'data pelatih telah ditambahkan');
        redirect('pelatih');
    }

    function delPelatih($np)
    {
        $where = array('np' => $np);
        $where2 = array('username' => $np);
        $this->M_default->hapus($where, 'tb_pelatih');
        $this->M_default->hapus($where2, 'user');
        $this->session->set_flashdata('message', 'data pelatih telah dihapus');
        redirect('pelatih');
    }

    function updatePelatih()
    {
        $id = $this->input->post('id');
        $np = htmlspecialchars($this->input->post('np'));
        $nama = htmlspecialchars($this->input->post('nama'));
        $tpt_lahir = htmlspecialchars($this->input->post('tpt_lahir'));
        $tgl_lahir = htmlspecialchars($this->input->post('tgl_lahir'));
        $telp = htmlspecialchars($this->input->post('telp'));
        $alamat = htmlspecialchars($this->input->post('alamat'));

        $get_old_np = $this->db->query("SELECT * FROM tb_pelatih WHERE id = '$id'")->row_array();
        $old_np = $get_old_np['np'];

        $id_user = $this->db->query("SELECT * FROM user WHERE username = '$old_np'")->row_array();
        $id_pelatih = $id_user['id'];

        $data = array(
            'np' => $np,
            'nama' => $nama,
            'tpt_lahir' => $tpt_lahir,
            'tgl_lahir' => $tgl_lahir,
            'telp' => $telp,
            'alamat' => $alamat
        );

        $data2 = array(
            'username' => $np,
            'password' => password_hash($np, PASSWORD_DEFAULT),
            'nama' => $nama
        );

        $where = array(
            'id' => $id
        );

        $where2 = array(
            'id' => $id_pelatih
        );

        $this->M_default->update($where, $data, 'tb_pelatih');
        $this->M_default->update($where2, $data2, 'user');
        $this->session->set_flashdata('message', 'data pelatih telah diperbarui');
        redirect('pelatih');
    }


    function users()
    {
        $data['title'] = 'Kelola Akun';
        $data['user'] = $this->db->query('SELECT * from user WHERE level != "Administrator" AND level != "Manager" ORDER BY level DESC')->result();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/tabelAkun', $data);
        $this->load->view('templates/footer');
    }


    function delete_user($id)
    {
        $where = array('id' => $id);
        $this->M_default->hapus($where, 'user');
        $this->session->set_flashdata('message', 'data telah dihapus');
        redirect('users');
    }

    function update_user()
    {
        $id = $this->input->post('id');
        $username = htmlspecialchars($this->input->post('username'));
        $nama = htmlspecialchars($this->input->post('nama'));
        $level = htmlspecialchars($this->input->post('level'));
        $data = array(
            'username' => $username,
            'level' => $level,
            'nama' => $nama
        );
        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'user');
        $this->session->set_flashdata('message', 'data telah diperbarui');
        redirect('users');
    }



    function chat()
    {
        $kode_chat = htmlspecialchars($this->input->post('kode_chat'));
        $tanggal = htmlspecialchars($this->input->post('tanggal'));
        $as = htmlspecialchars($this->input->post('as'));
        $pesan = htmlspecialchars($this->input->post('pesan'));
        $username = $this->session->userdata('nama');

        $data = array(
            'kode_chat' => $kode_chat,
            'tanggal' => $tanggal,
            'sebagai' => $as,
            'pesan' => $pesan,
            'un_pengirim' => $username,
            'status' => 0
        );

        $this->M_default->input($data, 'chat');
        $this->session->set_flashdata('message', 'pesan terkirim');
        redirect('contact/' . $kode_chat);
    }

    function read()
    {
        $kode_chat = $this->uri->segment(2);
        $data = array(
            'status' => 1
        );
        $where = array(
            'kode_chat' => $kode_chat,
            'sebagai !=' => "admin"
        );

        $this->M_default->update($where, $data, 'chat');
        redirect('contact/' . $kode_chat);
    }

    function contact()
    {
        $data['kode_chat'] = $this->uri->segment(2);

        $data['title'] = 'Contact';
        $data['dokter'] = $this->M_default->getall('tb_dokter')->result();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/contact', $data);
        $this->load->view('templates/footer');
    }

    function tabelAtlet()
    {
        $data['title'] = 'Daftar Atlet';
        $data['user'] = $this->db->query("SELECT * from tb_atlet WHERE status = 1")->result();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/tabelAtlet', $data);
        $this->load->view('templates/footer');
    }

    function addAtlet()
    {
        $nik = htmlspecialchars($this->input->post('nik'));
        $nama = htmlspecialchars($this->input->post('nama'));
        $tpt_lahir = htmlspecialchars($this->input->post('tpt_lahir'));
        $tgl_lahir = htmlspecialchars($this->input->post('tgl_lahir'));
        $telp = htmlspecialchars($this->input->post('telp'));
        $alamat = htmlspecialchars($this->input->post('alamat'));
        $jk = htmlspecialchars($this->input->post('jk'));
        $kelas = htmlspecialchars($this->input->post('kelas'));

        $data = array(
            'nik' => $nik,
            'nama' => $nama,
            'tpt_lahir' => $tpt_lahir,
            'tgl_lahir' => $tgl_lahir,
            'telp' => $telp,
            'alamat' => $alamat,
            'jk' => $jk,
            'kelas' => $kelas
        );

        $data2 = array(
            'username' => $nik,
            'password' => password_hash($nik, PASSWORD_DEFAULT),
            'nama' => $nama,
            'level' => 'Atlet'
        );

        $this->M_default->input($data, 'tb_atlet');
        $this->M_default->input($data2, 'user');
        $this->session->set_flashdata('message', 'data atlet telah ditambahkan');
        redirect('atlet');
    }

    function delAtlet($nik)
    {
        $where = array('nik' => $nik);
        $where2 = array('username' => $nik);
        $this->M_default->hapus($where, 'tb_atlet');
        $this->M_default->hapus($where2, 'user');
        $this->session->set_flashdata('message', 'data atlet telah dihapus');
        redirect('atlet');
    }

    function updateAtlet()
    {
        $id = htmlspecialchars($this->input->post('id'));
        $nik = htmlspecialchars($this->input->post('nik'));
        $nama = htmlspecialchars($this->input->post('nama'));
        $tpt_lahir = htmlspecialchars($this->input->post('tpt_lahir'));
        $tgl_lahir = htmlspecialchars($this->input->post('tgl_lahir'));
        $telp = htmlspecialchars($this->input->post('telp'));
        $alamat = htmlspecialchars($this->input->post('alamat'));
        $jk = htmlspecialchars($this->input->post('jk'));
        $kelas = htmlspecialchars($this->input->post('kelas'));

        $get_old_nik = $this->db->query("SELECT * FROM tb_atlet WHERE id = '$id'")->row_array();
        $old_nik = $get_old_nik['nik'];

        $id_user = $this->db->query("SELECT * FROM user WHERE username = '$old_nik'")->row_array();

        $data = array(
            'nik' => $nik,
            'nama' => $nama,
            'tpt_lahir' => $tpt_lahir,
            'tgl_lahir' => $tgl_lahir,
            'telp' => $telp,
            'alamat' => $alamat,
            'jk' => $jk,
            'kelas' => $kelas
        );

        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');

        $data2 = array(
            'username' => $nik,
            'nama' => $nama,
            'password' => password_hash($nik, PASSWORD_DEFAULT)
        );

        $where2 = array(
            'id' => $id_user['id']
        );

        $this->M_default->update($where2, $data2, 'user');

        $this->session->set_flashdata('message', 'data atlet telah diperbarui');
        redirect('atlet');
    }

    function wpPengalaman()
    {
        $data['title'] = 'WP Seleksi Pengalaman';
        $data['c1'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1')->row_array();
        $data['c2'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 1')->row_array();
        $data['c3'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 2')->row_array();
        $data['c4'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 3')->row_array();
        $data['c5'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 4')->row_array();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/wpPengalaman', $data);
        $this->load->view('templates/footer');
    }

    function wpSetup()
    {
        $data['title'] = 'WP Seleksi Teknis';
        $data['c1'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1')->row_array();
        $data['c2'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 1')->row_array();
        $data['c3'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 2')->row_array();
        $data['c4'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 3')->row_array();
        $data['c5'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 4')->row_array();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/wpSetup', $data);
        $this->load->view('templates/footer');
    }

    function setWPP()
    {
        $nama_kriteria_1 = htmlspecialchars($this->input->post('nama_kriteria_1'));
        $nama_kriteria_2 = htmlspecialchars($this->input->post('nama_kriteria_2'));
        $nama_kriteria_3 = htmlspecialchars($this->input->post('nama_kriteria_3'));
        $nama_kriteria_4 = htmlspecialchars($this->input->post('nama_kriteria_4'));
        $bobot_1 = htmlspecialchars($this->input->post('bobot_1'));
        $bobot_2 = htmlspecialchars($this->input->post('bobot_2'));
        $bobot_3 = htmlspecialchars($this->input->post('bobot_3'));
        $bobot_4 = htmlspecialchars($this->input->post('bobot_4'));

        $weight = $bobot_1 + $bobot_2 + $bobot_3 + $bobot_4;

        $data1 = array(
            'nama_kriteria' => $nama_kriteria_1,
            'bobot' => $bobot_1,
            'weight' => $bobot_1 / $weight
        );
        $where1 = array(
            'kriteria' => 'c1'
        );

        $data2 = array(
            'nama_kriteria' => $nama_kriteria_2,
            'bobot' => $bobot_2,
            'weight' => $bobot_2 / $weight
        );
        $where2 = array(
            'kriteria' => 'c2'
        );

        $data3 = array(
            'nama_kriteria' => $nama_kriteria_3,
            'bobot' => $bobot_3,
            'weight' => $bobot_3 / $weight
        );
        $where3 = array(
            'kriteria' => 'c3'
        );

        $data4 = array(
            'nama_kriteria' => $nama_kriteria_4,
            'bobot' => $bobot_4,
            'weight' => $bobot_4 / $weight
        );
        $where4 = array(
            'kriteria' => 'c4'
        );

        $this->M_default->update($where1, $data1, 'wp_regis');
        $this->M_default->update($where2, $data2, 'wp_regis');
        $this->M_default->update($where3, $data3, 'wp_regis');
        $this->M_default->update($where4, $data4, 'wp_regis');
        $this->session->set_flashdata('message', 'pengaturan berhasil disimpan');
        redirect('wp-p');
    }

    function setWP()
    {
        $nama_kriteria_1 = htmlspecialchars($this->input->post('nama_kriteria_1'));
        $nama_kriteria_2 = htmlspecialchars($this->input->post('nama_kriteria_2'));
        $nama_kriteria_3 = htmlspecialchars($this->input->post('nama_kriteria_3'));
        $nama_kriteria_4 = htmlspecialchars($this->input->post('nama_kriteria_4'));
        $nama_kriteria_5 = htmlspecialchars($this->input->post('nama_kriteria_5'));
        $bobot_1 = htmlspecialchars($this->input->post('bobot_1'));
        $bobot_2 = htmlspecialchars($this->input->post('bobot_2'));
        $bobot_3 = htmlspecialchars($this->input->post('bobot_3'));
        $bobot_4 = htmlspecialchars($this->input->post('bobot_4'));
        $bobot_5 = htmlspecialchars($this->input->post('bobot_5'));
        $pg_1 = htmlspecialchars($this->input->post('pg_1'));
        $pg_2 = htmlspecialchars($this->input->post('pg_2'));
        $pg_3 = htmlspecialchars($this->input->post('pg_3'));
        $pg_4 = htmlspecialchars($this->input->post('pg_4'));
        $pg_5 = htmlspecialchars($this->input->post('pg_5'));

        $weight = $bobot_1 + $bobot_2 + $bobot_3 + $bobot_4 + $bobot_5;

        $data1 = array(
            'nama_kriteria' => $nama_kriteria_1,
            'bobot' => $bobot_1,
            'weight' => $bobot_1 / $weight,
            'pg' => $pg_1
        );
        $where1 = array(
            'kriteria' => 'c1'
        );

        $data2 = array(
            'nama_kriteria' => $nama_kriteria_2,
            'bobot' => $bobot_2,
            'weight' => $bobot_2 / $weight,
            'pg' => $pg_2
        );
        $where2 = array(
            'kriteria' => 'c2'
        );

        $data3 = array(
            'nama_kriteria' => $nama_kriteria_3,
            'bobot' => $bobot_3,
            'weight' => $bobot_3 / $weight,
            'pg' => $pg_3
        );
        $where3 = array(
            'kriteria' => 'c3'
        );

        $data4 = array(
            'nama_kriteria' => $nama_kriteria_4,
            'bobot' => $bobot_4,
            'weight' => $bobot_4 / $weight,
            'pg' => $pg_4
        );
        $where4 = array(
            'kriteria' => 'c4'
        );

        $data5 = array(
            'nama_kriteria' => $nama_kriteria_5,
            'bobot' => $bobot_5,
            'weight' => $bobot_5 / $weight,
            'pg' => $pg_5
        );
        $where5 = array(
            'kriteria' => 'c5'
        );

        $this->M_default->update($where1, $data1, 'tb_wp');
        $this->M_default->update($where2, $data2, 'tb_wp');
        $this->M_default->update($where3, $data3, 'tb_wp');
        $this->M_default->update($where4, $data4, 'tb_wp');
        $this->M_default->update($where5, $data5, 'tb_wp');
        $this->session->set_flashdata('message', 'pengaturan berhasil disimpan');
        redirect('wp');
    }

    function tabelBatch()
    {
        $data['title'] = 'Daftar Batch';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/tabelBatch', $data);
        $this->load->view('templates/footer');
    }

    function addBatch()
    {
        $count = $this->M_default->getAll('tb_batch')->num_rows();
        $angka_3_digit = sprintf("%03d", $count + 1);
        $kode_batch = "BATCH" . $angka_3_digit;
        $nama = htmlspecialchars($this->input->post('nama'));
        $keterangan = htmlspecialchars($this->input->post('keterangan'));

        $data = array(
            'kode_batch' => $kode_batch,
            'nama' => $nama,
            'keterangan' => $keterangan,
            'status' => 0
        );

        $this->M_default->input($data, 'tb_batch');
        $this->session->set_flashdata('message', 'data batch telah ditambahkan');
        redirect('batch');
    }

    function delBatch($kode_batch)
    {
        $where = array('kode_batch' => $kode_batch);
        $this->M_default->hapus($where, 'tb_batch');
        $this->session->set_flashdata('message', 'data batch telah dihapus');
        redirect('batch');
    }

    function setBatch($kode_batch)
    {
        $get = $this->db->query("SELECT * FROM tb_batch WHERE kode_batch = '$kode_batch'")->row_array();
        $status = $get['status'];

        if ($status == 1) {

            $data2 = array(
                'status' => 0
            );
            $where2 = array(
                'kode_batch' => $kode_batch
            );
            $this->M_default->update($where2, $data2, 'tb_batch');
        } else {

            $data = array(
                'status' => 1
            );
            $where = array(
                'kode_batch' => $kode_batch
            );

            $this->M_default->update($where, $data, 'tb_batch');
        }

        redirect('batch');
    }

    function dataSeleksi()
    {
        $data['title'] = 'Data Seleksi';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();

        if (!$get) {
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/noBatch', $data);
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
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/dataSeleksi', $data);
            $this->load->view('templates/footer');
        }
    }

    function dataSeleksiPengalaman()
    {
        $data['title'] = 'Data Seleksi';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();

        if (!$get) {
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/noBatch', $data);
            $this->load->view('templates/footer');
        } else {
            $data['title'] = 'Hasil Seleksi Registrasi';
            $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
            $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
            $kode_batch = $get['kode_batch'];
            $data['nama_batch'] = $get['nama'];
            $data['keterangan'] = $get['keterangan'];
            $data['kode_batch'] = $kode_batch;
            $data['c1'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1')->row_array();
            $data['c2'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 1')->row_array();
            $data['c3'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 2')->row_array();
            $data['c4'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 3')->row_array();
            $data['atlet'] = $this->db->query('SELECT * FROM tb_atlet')->result();
            $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND  status = 1 ORDER BY result DESC")->result();
            $cek = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND  status = 1 AND berkas = 1")->row_array();
            $data['href'] = ($cek) ? "href" : "";
            $kode_batch = $get['kode_batch'];
            $data['user'] = $this->db->query("SELECT * from tb_atlet WHERE valid = 1 AND status = 1 AND kode_batch = '$kode_batch'")->result();
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/hasilPengalaman', $data);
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
            'result2' => 0,
            'pg' => 0
        );

        $where = array('id' => $id);

        $this->M_default->update($where, $data, 'tb_atlet');
        $this->session->set_flashdata('message', 'data nilai telah dihapus');
        redirect('seleksi');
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

        if ($nilai_1 < $w1['pg']) {
            $pg = 0;
        } else if ($nilai_2 < $w2['pg']) {
            $pg = 0;
        } else if ($nilai_3 < $w3['pg']) {
            $pg = 0;
        } else if ($nilai_4 < $w4['pg']) {
            $pg = 0;
        } else if ($nilai_5 < $w5['pg']) {
            $pg = 0;
        } else {
            $pg = 1;
        }

        $data = array(
            'c1' => $nilai_1,
            'c2' => $nilai_2,
            'c3' => $nilai_3,
            'c4' => $nilai_4,
            'c5' => $nilai_5,
            's2' => $s,
            'pg' => $pg
        );

        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');
        $this->session->set_flashdata('message', 'data nilai telah ditambahkan');
        redirect('seleksi');
    }

    function prosesWP($kode_batch)
    {
        $total = $this->db->select_sum('s2')
            ->where('kode_batch', $kode_batch)
            ->where('pg', 1)
            ->get('tb_atlet')
            ->row()
            ->s2;

        $data = $this->db->select('id, s2')
            ->where('pg', 1)
            ->get('tb_atlet')->result();

        foreach ($data as $row) {
            $result = $row->s2 / $total;

            $this->db->where('id', $row->id);
            $this->db->update('tb_atlet', ['result2' => $result]);
        }

        $this->session->set_flashdata('message', 'perhitungan selesai');
        redirect('seleksi');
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
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/hasilSeleksi', $data);
        $this->load->view('templates/footer');
    }

    function verif()
    {
        $data['title'] = 'Verifikasi Registrasi Akun';
        $get = $this->db->query('SELECT * FROM tb_batch WHERE status = 1')->row_array();

        if (!$get) {
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/noBatch', $data);
            $this->load->view('templates/footer');
        } else {
            $kode_batch = $get['kode_batch'];
            $data['kode_batch'] = $kode_batch;
            $data['user'] = $this->db->query("SELECT * from tb_atlet WHERE status = 0 AND kode_batch = '$kode_batch'")->result();
            $this->load->view('templates/sidebar', $data);
            $this->load->view('admin/tabelVerif', $data);
            $this->load->view('templates/footer');
        }
    }

    function acc()
    {
        $id = $this->uri->segment(2);

        $data = array(
            'valid' => 1,
            'status' => 1,
            'file' => "no_files.pdf"
        );
        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');

        $nik = $this->db->query("SELECT nik FROM tb_atlet WHERE id = ?", [$id])->row()->nik ?? null;
        $nama = $this->db->query("SELECT nama FROM tb_atlet WHERE id = ?", [$id])->row()->nama ?? null;

        $data2 = array(
            'username' => $nik,
            'password' => password_hash($nik, PASSWORD_DEFAULT),
            'nama' => $nama,
            'level' => "Atlet"
        );

        $this->M_default->input($data2, 'user');
        redirect('verif-akun/');
    }

    function acc_backup()
    {
        $id = $this->uri->segment(2);

        $data = $this->db->query("SELECT * from tb_atlet WHERE id = '$id'")->row_array();
        $w1 = $this->db->query('SELECT * FROM wp_regis LIMIT 1')->row_array();
        $w2 = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 1')->row_array();
        $w3 = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 2')->row_array();
        $w4 = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 3')->row_array();

        $pow1 = ($data['nilai'] + 0.001) ** $w1['weight'];
        $pow2 = ($data['pengalaman'] + 0.001) ** $w2['weight'];
        $pow3 = ($data['prestasi'] + 0.001) ** $w3['weight'];
        $pow4 = ($data['turnament'] + 0.001) ** $w4['weight'];

        $s = $pow1 * $pow2 * $pow3 * $pow4;

        $data = array(
            'valid' => 1,
            's' => $s
        );
        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');
        redirect('verif-akun/');
    }

    function dec()
    {
        $id = $this->uri->segment(2);
        $data = array(
            'valid' => 0
        );
        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');
        redirect('verif-akun/');
    }

    function accBerkas()
    {
        $id = $this->uri->segment(2);
        $berkas = $this->db->query("SELECT berkas FROM tb_atlet WHERE id = ?", [$id])->row()->berkas ?? null;
        $status = ($berkas == 1) ? 0 : 1;


        $data = array(
            'berkas' => $status
        );
        $where = array(
            'id' => $id
        );

        $this->M_default->update($where, $data, 'tb_atlet');
        redirect('seleksi-pengalaman/');
    }

    function hasilRegis($kode_batch)
    {
        $data['title'] = 'Hasil Seleksi Registrasi';
        $data['batch'] = $this->db->query('SELECT * FROM tb_batch ORDER BY status DESC, kode_batch DESC')->result();
        $data['count'] = $this->M_default->getAll('tb_batch')->num_rows();
        $get = $this->db->query("SELECT * FROM tb_batch WHERE kode_batch = '$kode_batch' ")->row_array();

        $data['nama_batch'] = $get['nama'];
        $data['keterangan'] = $get['keterangan'];
        $data['kode_batch'] = $kode_batch;
        $data['c1'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1')->row_array();
        $data['c2'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 1')->row_array();
        $data['c3'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 2')->row_array();
        $data['c4'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 3')->row_array();
        $data['atlet'] = $this->db->query('SELECT * FROM tb_atlet')->result();
        $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND  status = 1 ORDER BY result DESC")->result();

        $kode_batch = $get['kode_batch'];
        $data['user'] = $this->db->query("SELECT * from tb_atlet WHERE valid = 1 AND status = 1 AND kode_batch = '$kode_batch'")->result();
        $this->load->view('templates/sidebar', $data);
        $this->load->view('admin/hasilRegis', $data);
        $this->load->view('templates/footer');
    }

    function setRegis($kode_batch)
    {
        $total = $this->db->select_sum('s')
            ->where('kode_batch', $kode_batch)
            ->where('valid', 1)
            ->where('berkas', 1)
            ->get('tb_atlet')
            ->row()
            ->s;

        $data = $this->db
            ->select('id, s')
            ->where('valid', 1)
            ->where('kode_batch', $kode_batch)
            ->get('tb_atlet')
            ->result();

        foreach ($data as $row) {
            $result = $row->s / $total;

            $this->db->where('id', $row->id);
            $this->db->update('tb_atlet', ['result' => $result, 'status' => 1]);
        }

        $this->session->set_flashdata('message', 'perhitungan selesai');
        redirect('seleksi-pengalaman/');
    }

    function setKuota($kode_batch)
    {
        $kuota = htmlspecialchars($this->input->post('kuota'));

        $where = array(
            'kode_batch' => $kode_batch
        );

        $data = array(
            'kuota' => $kuota
        );

        $this->M_default->update($where, $data, 'tb_batch');

        redirect('batch/');
    }

    function printP($kode_batch)
    {
        $data['c1'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1')->row_array();
        $data['c2'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 1')->row_array();
        $data['c3'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 2')->row_array();
        $data['c4'] = $this->db->query('SELECT * FROM wp_regis LIMIT 1 OFFSET 3')->row_array();
        $data['kode_batch'] = $kode_batch;
        $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND  status = 1 ORDER BY result DESC")->result();
        $this->load->view('admin/laporan-p', $data);
    }

    function printT($kode_batch)
    {
        $data['c1'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1')->row_array();
        $data['c2'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 1')->row_array();
        $data['c3'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 2')->row_array();
        $data['c4'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 3')->row_array();
        $data['c5'] = $this->db->query('SELECT * FROM tb_wp LIMIT 1 OFFSET 4')->row_array();
        $data['atlet'] = $this->db->query("SELECT * FROM tb_atlet WHERE status = 1 AND kode_batch = '$kode_batch' AND c1 = 0 AND c2 = 0 AND c3 = 0 AND c4 = 0 AND c5 = 0")->result();
        $data['seleksi'] = $this->db->query("SELECT * FROM tb_atlet WHERE kode_batch = '$kode_batch' AND s2 != 0 ORDER BY result DESC")->result();
        $data['kode_batch'] = $kode_batch;
        $this->load->view('admin/laporan-t', $data);
    }
}
