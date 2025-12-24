<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Views;

class VProforma
{
    public function showForm(array $servicios)
    {
        $content = '../templates/proforma.html';
        include '../templates/base.html';
    }

    public function showProforma(array $proforma, array $cliente, array $servicios)
    {
        $content = '../templates/comprobante.html';
        include '../templates/base.html';
    }
}
