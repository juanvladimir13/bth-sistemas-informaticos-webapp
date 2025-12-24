<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Views;

class VCliente
{
    public function showIndex(array $rows): void
    {
        $content = '../templates/clientes.html';
        include '../templates/base.html';
    }
}
