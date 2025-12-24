<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

require '../vendor/autoload.php';

use SistemasInformaticos\Servicios\Http\Controllers\CCliente;
use SistemasInformaticos\Servicios\Http\Controllers\CProforma;
use SistemasInformaticos\Servicios\Http\Controllers\CServicio;

$uri = $_SERVER['REQUEST_URI'] ?? '';

if ($uri == '/' || $uri == '') {
    $controller = new CServicio();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showIndex();
    }
}

if ($uri == '/proforma') {
    $controller = new CProforma();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showForm();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $request = $_POST;
        $controller->store($request);
    }
}

if ($uri == '/servicio') {
    $controller = new CServicio();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showForm();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $request = $_POST;
        $controller->store($request);
    }
}

if ($uri == '/cliente') {
    $controller = new CCliente();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showIndex();
    }
}
