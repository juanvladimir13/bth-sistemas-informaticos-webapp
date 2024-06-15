<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

require './vendor/autoload.php';

use App\Controllers\CCliente;
use App\Controllers\CProforma;
use App\Controllers\CServicio;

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
        $request = [...$_POST];
        $controller->store($request);
    }
}

if ($uri == '/smjv/servicio') {
    $controller = new CServicio();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showForm();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $request = [...$_POST];
        $controller->store($request);
    }
}

if ($uri == '/smjv/cliente') {
    $controller = new CCliente();
    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $controller->showIndex();
    }
}
