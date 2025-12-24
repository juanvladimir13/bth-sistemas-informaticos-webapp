<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Controllers;

use SistemasInformaticos\Servicios\Http\Models\MCliente;
use SistemasInformaticos\Servicios\Http\Models\MDetalleProforma;
use SistemasInformaticos\Servicios\Http\Models\MProforma;
use SistemasInformaticos\Servicios\Http\Models\MServicio;
use SistemasInformaticos\Servicios\Http\Views\VProforma;

class CProforma
{
    private MProforma $model;
    private VProforma $view;

    private MCliente $modelCliente;

    private MServicio $modelServicio;
    private MDetalleProforma $modelDetalleProforma;

    public function __construct()
    {
        $this->model = new MProforma();
        $this->view = new VProforma();

        $this->modelDetalleProforma = new MDetalleProforma();
        $this->modelCliente = new MCliente();
        $this->modelServicio = new MServicio();
    }

    public function showForm(): void
    {
        $servicios = $this->modelServicio->fetchAll();
        $this->view->showForm($servicios);
    }

    public function store(array $request): void
    {
        $clienteData = [
            'nombres' => $request['nombres'] ?? '',
            'apellidos' => $request['apellidos'] ?? '',
            'celular_personal' => $request['celular_personal'] ?? '',
            'celular_empresa' => $request['celular_empresa'] ?? '',
            'empresa' => $request['empresa'] ?? ''
        ];

        $serviciosData = $request['servicios'] ?? [];

        if (count($serviciosData) == 0) {
            header('Location: /proforma');
            return;
        }

        $this->modelCliente->setData($clienteData);
        $rowCliente = $this->modelCliente->save();

        $proformaData = ['cliente_id' => $rowCliente['id']];
        $this->model->setData($proformaData);
        $rowProforma = $this->model->save();

        foreach ($serviciosData as $servicio) {
            $this->modelDetalleProforma->setData([
                'proforma_id' => $rowProforma['id'],
                'servicio_id' => $servicio
            ]);

            $this->modelDetalleProforma->save();
        }

        $servicios = $this->modelDetalleProforma->fetchAll($rowProforma['id']);
        $this->view->showProforma($rowProforma, $rowCliente, $servicios);
    }
}
