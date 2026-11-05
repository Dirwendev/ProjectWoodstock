<?php
class kayu_m extends CI_Model {
    public function get($id = null)
    {
        $this->db->select('*');
        $this->db->from('tb_kayu');
        if ($id != null) {
            $this->db->where('id_kayu', $id);
        }
        return $this->db->get();
    }

    public function add($data)
    {
        $param = [
            'jeniskayu' => $data['jeniskayu'],
            'medilin' => $data['medilin'],
            'panjang' => $data['panjang'],
            'volume' => $data['volume']
        ];
        $this->db->insert('tb_kayu', $param);
    }

    public function edit($data)
    {
        if (empty($data['id'])) {
            return false;
        }

        $param = [
            'jeniskayu' => $data['jeniskayu'],
            'medilin' => $data['medilin'],
            'panjang' => $data['panjang'],
            'volume' => $data['volume']
        ];
        $this->db->where('id_kayu', $data['id']);
        $this->db->update('tb_kayu', $param);
        return true;
    }

    public function delete($id)
    {
        $id = filter_var($id, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            return false;
        }

        $this->db->where('id_kayu', $id);
        $this->db->delete('tb_kayu');
        return $this->db->affected_rows() === 1;
    }
}