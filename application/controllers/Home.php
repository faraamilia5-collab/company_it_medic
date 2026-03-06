<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Memastikan helper URL aktif untuk fungsi base_url() dan site_url()
        $this->load->helper('url');
    }

    // HALAMAN UTAMA
    public function index() {
        $this->load->view('home');
    }

    // TENTANG KAMI & TURUNANNYA
    public function tentang_kami() {
        $this->load->view('about');
    }

    public function sejarah() {
        $this->load->view('sejarah');
    }

    public function visi_misi() {
        $this->load->view('visi_misi');
    }

    public function integrasi() {
    $this->load->view('header');
    $this->load->view('integrasi'); // Memanggil file integrasi.php
    $this->load->view('footer');
}

public function e_pasien() {
    $this->load->view('header');
    $this->load->view('e_pasien'); // Memanggil file e_pasien.php
    $this->load->view('footer');
}

    // INFO (Berita & FAQ)
    public function berita() {
        $this->load->view('berita');
    }

   public function detail_berita($id = 1) {
    $this->load->view('detail_berita');
    }

    // FASILITAS & GALERI
    public function fasilitas() {
        $this->load->view('fasilitas');
    }

    public function fasilitas_pelayanan() {
    $this->load->view('fasilitas_pelayanan');
    }

public function fasilitas_instalasi() {
    $this->load->view('fasilitas_instalasi');
    }

    public function galeri() {
        $this->load->view('galeri');
    }

    // HUBUNGI KAMI
    public function hubungi_kami() {
        $data['title'] = "Hubungi Kami - Techno Medic";
        $this->load->view('contact', $data); 
    }

    // KARIR & REKRUTMEN
    public function kesempatan_berkarir() {
        $this->load->view('karir');
    }

    public function daftar_kerja() {
        $this->load->view('form_daftar');
    }
}