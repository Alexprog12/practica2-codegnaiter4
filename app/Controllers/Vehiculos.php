<?php

namespace App\Controllers;

use App\Models\VehiculoModel;

class Vehiculos extends BaseController
{
    public function index()
    {
        $model = new VehiculoModel();
        $data['vehiculos'] = $model->findAll();
        
        return view('vehiculos/index', $data);
    }

    public function create()
    {
        return view('vehiculos/create');
    }

    public function store()
    {
        $model = new VehiculoModel();
        
        $data = [
            'marca'=> $this->request->getPost('marca'),
            'modelo'=> $this->request->getPost('modelo'),
            'placa'=> $this->request->getPost('placa'),
            'anio_fabricacion' => $this->request->getPost('anio_fabricacion')
        ];
        
        $model->insert($data);
        return redirect()->to('/vehiculos');
    }

    public function edit($id = null)
    {
        $model = new VehiculoModel();
        $data['vehiculo'] = $model->find($id);
        
        return view('vehiculos/edit', $data);
    }

    public function update($id = null)
    {
        $model = new VehiculoModel();
        
        $data = [
            'marca'=> $this->request->getPost('marca'),
            'modelo'=> $this->request->getPost('modelo'),
            'placa'=> $this->request->getPost('placa'),
            'anio_fabricacion' => $this->request->getPost('anio_fabricacion')
        ];
        
        $model->update($id, $data);
        return redirect()->to('/vehiculos');
    }

    public function delete($id = null)
    {
        $model = new VehiculoModel();
        $model->delete($id);
        
        return redirect()->to('/vehiculos');
    }
}