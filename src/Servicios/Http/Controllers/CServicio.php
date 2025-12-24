<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Controllers;

use SistemasInformaticos\Servicios\Http\Models\MServicio;
use SistemasInformaticos\Servicios\Http\Views\VServicio;

class CServicio
{
    private MServicio $model;
    private VServicio $view;

    public function __construct()
    {
        $this->model = new MServicio();
        $this->view = new VServicio();
    }

    public function showForm(): void
    {
        $rows = $this->model->fetchAll();
        $this->view->showForm($rows);
    }

    public function store(array $request): void
    {
        $this->model->setData($request);
        $data = $this->model->save();
        $rows = [];
        if ($data) {
            $rows = $this->model->fetchAll();
        }
        $this->view->showData($data, $rows);
    }

    public function find(int $id): void
    {
        $data = $this->model->find($id);
        $rows = $this->model->fetchAll();
        $this->view->showData($data, $rows);
    }

    public function showIndex(): void
    {
        $rows = $this->model->fetchAll();
        $this->view->showIndex($rows);
    }
}
