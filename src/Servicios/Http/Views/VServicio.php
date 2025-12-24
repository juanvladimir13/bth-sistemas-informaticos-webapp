<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Views;

class VServicio
{

    public function showForm(array $rows): void
    {
        $content = '../templates/servicio.html';
        include '../templates/base.html';
    }

    public function showData(array $data, array $rows): void
    {
        $content = '../templates/servicio.html';
        include '../templates/base.html';
    }

    public function showIndex(array $rows): void
    {
        $content = '../templates/servicios.html';
        include '../templates/base.html';
    }
}
