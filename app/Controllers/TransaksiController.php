<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Services\RajaOngkirService;
use App\Models\TransactionModel;
use App\Models\TransactionDetailModel;

class TransaksiController extends BaseController
{
    protected $cart;
    protected $transactionModel;
    protected $transactionDetailModel;

    public function __construct()
    {
        helper(['number', 'form', 'diskon', 'transaksi']);

        $this->cart = service('cart');

        $this->transactionModel = new TransactionModel();
        $this->transactionDetailModel = new TransactionDetailModel();
    }

    public function index()
    {
        $data = [
            'items' => $this->cart->contents(),
            'total' => $this->cart->total()
        ];

        return view('v_keranjang', $data);
    }

    public function cart_add()
    {
        $this->cart->insert([
            'id'      => $this->request->getPost('id'),
            'qty'     => 1,
            'price'   => $this->request->getPost('harga'),
            'name'    => $this->request->getPost('nama'),
            'options' => [
                'foto' => $this->request->getPost('foto')
            ]
        ]);

        session()->setFlashdata(
            'success',
            'Produk berhasil ditambahkan ke keranjang.
            <a href="' . base_url('keranjang') . '">Lihat</a>'
        );

        return redirect()->to(base_url('/'));
    }

    public function cart_edit()
    {
        $i = 1;

        foreach ($this->cart->contents() as $item) {
            $qty = $this->request->getPost('qty' . $i++);
            $this->cart->update([
                'rowid' => $item['rowid'],
                'qty'   => $qty
            ]);
        }

        session()->setFlashdata('success', 'Keranjang berhasil diperbarui');

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_delete($rowid)
    {
        $this->cart->remove($rowid);

        session()->setFlashdata('success', 'Produk berhasil dihapus dari keranjang');

        return redirect()->to(base_url('keranjang'));
    }

    public function cart_clear()
    {
        $this->cart->destroy();

        session()->setFlashdata('success', 'Keranjang berhasil dikosongkan');

        return redirect()->to(base_url('keranjang'));
    }

    public function checkout()
    {
        $total       = $this->cart->total();
        $kupon_code  = $this->request->getGet('kupon') ?? '';

        $diskon_kupon = hitung_diskon_kupon($total, $kupon_code);
        $biaya_admin  = hitung_biaya_admin($total);
        $cashback     = hitung_cashback($total);
        $subtotal     = $total - $diskon_kupon + $biaya_admin;

        $data = [
            'items'        => $this->cart->contents(),
            'total'        => $total,
            'kupon_code'   => strtoupper(trim($kupon_code)),
            'diskon_kupon' => $diskon_kupon,
            'biaya_admin'  => $biaya_admin,
            'cashback'     => $cashback,
            'subtotal'     => $subtotal,
        ];

        return view('v_checkout', $data);
    }

    public function destinations()
    {
        $search = $this->request->getGet('q');

        $service  = new RajaOngkirService();
        $response = $service->getDestination($search);

        $results = [];
        $data    = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'id'   => $item['id'],
                'text' => $item['label']
            ];
        }

        return $this->response->setJSON([
            'results' => $results
        ]);
    }

    public function costs()
    {
        $origin      = '64999';
        $destination = $this->request->getGet('destination');
        $weight      = '1000';
        $courier     = 'jne';

        $service  = new RajaOngkirService();
        $response = $service->getCost($origin, $destination, $weight, $courier);

        $results = [];
        $data    = $response['data'] ?? [];

        foreach ($data as $item) {
            $results[] = [
                'service'     => $item['service'],
                'description' => $item['description'],
                'cost'        => $item['cost'],
                'etd'         => $item['etd']
            ];
        }

        return $this->response->setJSON($results);
    }

    public function buy()
    {
        $total        = $this->request->getPost('total_harga_awal');
        $kupon_code   = strtoupper(trim($this->request->getPost('kupon_code') ?? ''));
        $ongkir       = (float) $this->request->getPost('ongkir');

        $diskon_kupon = hitung_diskon_kupon($total, $kupon_code);
        $biaya_admin  = hitung_biaya_admin($total);
        $cashback     = hitung_cashback($total);
        $subtotal     = $total - $diskon_kupon + $biaya_admin;
        $grand_total  = $subtotal + $ongkir;

        $transaction = [
            'username'     => $this->request->getPost('username'),
            'alamat'       => $this->request->getPost('alamat'),
            'ongkir'       => $ongkir,
            'diskon'       => 0,
            'biaya_admin'  => $biaya_admin,
            'kupon_code'   => $kupon_code ?: null,
            'diskon_kupon' => $diskon_kupon,
            'cashback'     => $cashback,
            'total_harga'  => $grand_total,
            'status'       => 0
        ];

        $this->transactionModel->insert($transaction);

        $transaction_id = $this->transactionModel->getInsertID();

        foreach ($this->cart->contents() as $item) {
            $detail = [
                'transaction_id' => $transaction_id,
                'product_id'     => $item['id'],
                'jumlah'         => $item['qty'],
                'diskon'         => 0,
                'subtotal_harga' => ($item['price'] * $item['qty'])
            ];
            $this->transactionDetailModel->insert($detail);
        }

        $this->cart->destroy();

        session()->setFlashdata('success', 'Pesanan berhasil dibuat');

        return redirect()->to(base_url('/'));
    }

    public function history()
    {
        $username = session()->get('username');

        $transactions   = $this->transactionModel->where('username', $username)->findAll();
        $transactionIds = array_column($transactions, 'id');
        $products       = $this->transactionDetailModel->getProductsByTransactionIds($transactionIds);

        $data = [
            'username'     => $username,
            'transactions' => $transactions,
            'products'     => $products
        ];

        return view('v_history', $data);
    }
}