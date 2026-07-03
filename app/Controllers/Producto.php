<?php
namespace App\Controllers;
use App\Models\ProductoModel;

class Producto extends BaseController
{
    public function index()
    {
        $model = new ProductoModel();
        $data['productos'] = $model->findAll();
        return view('productos/index', $data);
    }

    public function create()
    {
        return view('productos/create');
    }

    public function store()
    {
        $model = new ProductoModel();
        $model->save([
            'nombre'    => $this->request->getPost('nombre'),
            'codigo'    => $this->request->getPost('codigo'),
            'categoria' => $this->request->getPost('categoria'),
            'precio'    => $this->request->getPost('precio')
        ]);
        return redirect()->to('/producto');
    }

    public function delete($id = null)
    {
        $model = new ProductoModel();
        $model->delete($id);
        return redirect()->to('/producto');
    }
}