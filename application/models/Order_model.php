<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{
    private $_table = "orders";
    private $_detail = "order_detail";

    /**
     * Daftar label status pesanan
     */
    public function status_list()
    {
        return array(
            0 => 'Menunggu Konfirmasi',
            1 => 'Diproses',
            2 => 'Selesai',
            3 => 'Batal',
        );
    }

    /**
     * Generate nomor invoice : INV/YYYYMMDD/0001
     */
    public function no_invoice()
    {
        $tgl = date('Ymd');
        $prefix = 'INV/' . $tgl . '/';

        // ambil nomor urut tertinggi hari ini, bukan jumlah baris,
        // supaya nomor tidak terpakai ulang ketika ada pesanan yang dihapus
        $this->db->select('no_invoice');
        $this->db->like('no_invoice', $prefix, 'after');
        $this->db->order_by('no_invoice', 'DESC');
        $this->db->limit(1);
        $last = $this->db->get($this->_table)->row();

        $urut = $last ? ((int) substr($last->no_invoice, strlen($prefix))) + 1 : 1;

        return $prefix . str_pad($urut, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Membuat pesanan dari isi keranjang customer yang sedang aktif.
     * Mengembalikan idorder bila sukses, FALSE bila gagal.
     */
    public function create()
    {
        $sess = $this->session->userdata('customer');
        if (is_null($sess) || empty($sess['idcustomer'])) {
            return false;
        }

        $cart = $this->Something_model->cartcustomer();
        if (count($cart) == 0) {
            return false;
        }

        $post = $this->input->post();
        $nama   = isset($post['nama'])   && $post['nama']   != '' ? $post['nama']   : $sess['nama'];
        $nohp   = isset($post['nohp'])   && $post['nohp']   != '' ? $post['nohp']   : $sess['nohp'];
        $email  = isset($post['email'])  && $post['email']  != '' ? $post['email']  : $sess['email'];
        $alamat = isset($post['alamat']) && $post['alamat'] != '' ? $post['alamat'] : $sess['alamat'];

        $this->db->trans_start();

        $order = array(
            'no_invoice' => $this->no_invoice(),
            'idcustomer' => $sess['idcustomer'],
            'nama'       => $nama,
            'nohp'       => $nohp,
            'email'      => $email,
            'alamat'     => $alamat,
            'catatan'    => isset($post['catatan']) ? $post['catatan'] : null,
            'total'      => 0,
            'status'     => 0,
            'create_at'  => date('Y-m-d H:i:s'),
        );
        $this->db->insert($this->_table, $order);
        $idorder = $this->db->insert_id();

        $detail = array();
        $idcart = array();
        $total  = 0;
        foreach ($cart as $key => $value) {
            $harga    = (int) $value->harga;
            $jumlah   = (int) $value->jumlah;
            $subtotal = $harga * $jumlah;
            $total   += $subtotal;

            $detail[] = array(
                'idorder'    => $idorder,
                'idproduct'  => $value->idproduct,
                'nama'       => $value->nama,
                'harga'      => $harga,
                'jumlah'     => $jumlah,
                'subtotal'   => $subtotal,
                'keterangan' => $value->keterangan,
            );
            $idcart[] = $value->idcart;
        }
        $this->db->insert_batch($this->_detail, $detail);

        // update total pesanan
        $this->db->where('idorder', $idorder);
        $this->db->update($this->_table, array('total' => $total));

        // tandai baris keranjang sudah menjadi pesanan (status = 2)
        $this->db->where_in('idcart', $idcart);
        $this->db->update('cart', array('status' => '2'));

        // perbarui data customer agar admin follow up ke data terbaru
        $this->db->where('idcustomer', $sess['idcustomer']);
        $this->db->update('customer', array(
            'nama'   => $nama,
            'nohp'   => $nohp,
            'email'  => $email,
            'alamat' => $alamat,
        ));

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;
        }

        // segarkan session customer
        $sess['nama']   = $nama;
        $sess['nohp']   = $nohp;
        $sess['email']  = $email;
        $sess['alamat'] = $alamat;
        $this->session->set_userdata('customer', $sess);

        return $idorder;
    }

    /**
     * Ambil 1 pesanan berdasarkan id terenkripsi
     */
    public function detail($id)
    {
        $ids = decryption($id);
        if (!$ids) {
            return null;
        }

        return $this->db->get_where($this->_table, array('idorder' => $ids))->row();
    }

    /**
     * Ambil rincian item dari 1 pesanan
     */
    public function detailbyid($idorder)
    {
        $this->db->order_by('iddetail', 'ASC');
        return $this->db->get_where($this->_detail, array('idorder' => $idorder))->result();
    }

    /**
     * Daftar seluruh pesanan untuk back office
     */
    public function index()
    {
        $sql = "SELECT a.*, (SELECT COUNT(*) FROM order_detail b WHERE b.idorder = a.idorder) AS jmlitem
                FROM orders a ORDER BY a.idorder DESC";
        return $this->db->query($sql)->result();
    }

    public function updatestatus($id, $status)
    {
        $ids = decryption($id);
        if (!$ids) {
            return false;
        }

        $this->db->where('idorder', $ids);
        return $this->db->update($this->_table, array(
            'status'    => (int) $status,
            'update_at' => date('Y-m-d H:i:s'),
        ));
    }

    public function delete($id)
    {
        $ids = decryption($id);
        if (!$ids) {
            return false;
        }

        $this->db->trans_start();
        $this->db->delete($this->_detail, array('idorder' => $ids));
        $this->db->delete($this->_table, array('idorder' => $ids));
        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}
