<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class kayu extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('kayu_m');
    }

    public function index()
    {
        $data['kayu'] = $this->kayu_m->get()->result();
        $this->load->view('kayu_tampil', $data);
    }

    public function add()
    {
        $data['url'] = $this->config->base_url();
        $this->load->view('kayu_tambah', $data);
    }

    public function edit($id = null)
    {
        $query = $this->kayu_m->get($id);
        $data = array(
            'header' => 'Edit Data Kayu',
            'kayu' => $query->row()
        );

        $this->load->view('kayu_edit', $data);
    }

    public function proses()
    {
        $inputan = $this->input->post(null, true);

        if (isset($inputan['add']) || isset($inputan['edit'])) {
            if (!isset($inputan['panjang']) || !is_numeric($inputan['panjang']) || $inputan['panjang'] <= 0) {
                show_error('Panjang harus berupa angka lebih dari 0.', 400);
            }

            if (
                isset($inputan['add']) ||
                isset($inputan['diameter_pangkal']) ||
                isset($inputan['diameter_ujung'])
            ) {
                if (
                    !is_numeric($inputan['diameter_pangkal']) ||
                    !is_numeric($inputan['diameter_ujung']) ||
                    $inputan['diameter_pangkal'] <= 0 ||
                    $inputan['diameter_ujung'] <= 0
                ) {
                    show_error('Diameter pangkal dan diameter ujung harus berupa angka lebih dari 0.', 400);
                }

                $inputan['medilin'] = (
                    (float) $inputan['diameter_pangkal'] +
                    (float) $inputan['diameter_ujung']
                ) / 2;
            } elseif (!isset($inputan['medilin']) || !is_numeric($inputan['medilin']) || $inputan['medilin'] <= 0) {
                show_error('Diameter rata-rata harus berupa angka lebih dari 0.', 400);
            }

            $diameterMeter = (float) $inputan['medilin'] / 100;
            $panjangMeter = (float) $inputan['panjang'];
            $inputan['volume'] = (pi() / 4) * pow($diameterMeter, 2) * $panjangMeter;

            if (isset($inputan['add'])) {
                $this->kayu_m->add($inputan);
            } else {
                $this->kayu_m->edit($inputan);
            }
        } else {
            show_error('Permintaan tidak valid.', 400);
        }

        redirect('kayu');
    }

    public function delete()
    {
        if ($this->input->method(true) !== 'POST') {
            show_error('Metode permintaan tidak diizinkan.', 405);
        }

        if (!$this->kayu_m->delete($this->input->post('id'))) {
            show_error('Data kayu tidak dapat dihapus.', 409);
        }

        redirect('kayu');
    }
}