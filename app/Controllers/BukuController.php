<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BukuModel;

class BukuController extends BaseController
{
    public function index()
    {
        $model = new BukuModel();

        $data = [
            'title' => 'Data Buku',
            'books' => $model->findAll(),
        ];

        return view('books/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Warga',
        ];

        return view('books/create', $data);
    }

    public function save()
    {
        $model = new BukuModel();

        $data = [
            'titlle'            => $this->request->getPost('titlle'),
            'author'           => $this->request->getPost('author'),
            'publisher'         => $this->request->getPost('publisher'),
            'year'            => $this->request->getPost('year')
        ];

        $model->save($data);

        return redirect()->to('/buku')->with('success', 'Data warga berhasil disimpan.');
    }

    public function edit($id)
    {
        $model = new BukuModel();

        $data = [
            'title' => 'Edit Buku',
            'buku' => $model->find($id)
        ];

        return view('books/edit', $data);
    }

    public function update($id)
    {
        $model = new BukuModel();

        $data = [
            'titlle'            => $this->request->getPost('titlle'),
            'author'           => $this->request->getPost('author'),
            'publisher'         => $this->request->getPost('publisher'),
            'year'            => $this->request->getPost('year')
        ];

        $model->update($id, $data);

        return redirect()->to('/buku')->with('success', 'Data warga berhasil diperbarui.');
    }

    public function delete($id)
    {
        $model = new BukuModel();
        $model->delete($id);

        return redirect()->to('/buku')->with('success', 'Data warga berhasil dihapus.');
    }
}