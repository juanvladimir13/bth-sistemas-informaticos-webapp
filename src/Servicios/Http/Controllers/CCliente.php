<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Controllers;

use SistemasInformaticos\Servicios\Http\Models\MCliente;
use SistemasInformaticos\Servicios\Http\Views\VCliente;

class CCliente
{
    private MCliente $model;
    private VCliente $view;

    public function __construct()
    {
        $this->model = new MCliente();
        $this->view = new VCliente();
    }

    public function showIndex(): void
    {
        $rows = $this->model->fetchAll();
        $this->view->showIndex($rows);
    }
}
