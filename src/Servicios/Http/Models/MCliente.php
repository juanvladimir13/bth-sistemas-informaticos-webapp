<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Models;

use PGDatabase\Postgres;

class MCliente
{
    private const TABLE_NAME = 'public.cliente';
    private int $id;
    private string $nombres;
    private string $apellidos;
    private string $celular_personal;
    private string $celular_empresa;
    private string $empresa;

    public function setData(array $data): void
    {
        $this->id = \array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->nombres = \array_key_exists('nombres', $data) ? $data['nombres'] : '';
        $this->apellidos = \array_key_exists('apellidos', $data) ? $data['apellidos'] : '';
        $this->celular_personal = \array_key_exists('celular_personal', $data) ? $data['celular_personal'] : '';
        $this->celular_empresa = \array_key_exists('celular_empresa', $data) ? $data['celular_empresa'] : '';
        $this->empresa = \array_key_exists('empresa', $data) ? $data['empresa'] : '';
    }

    public function save(): array
    {
        if ($this->id !== 0) {
            $sw = Postgres::update(self::TABLE_NAME, $this->getData(), ['id' => $this->id]);
            return $sw ? $this->find($this->id) : [];
        }

        $id = Postgres::insert(self::TABLE_NAME, $this->getData());
        return $id !== 0 ? $this->find($id) : [];
    }

    public function find(int $value, string $column = 'id'): array
    {
        $query = sprintf('SELECT * FROM %s WHERE %s=$1;', self::TABLE_NAME, $column);
        $rows = Postgres::fetchAllParams($query, [$value]);
        return $rows ? $rows[0] : [];
    }

    public function fetchAll(int $limit = 0): array
    {
        $query = sprintf('SELECT * FROM %s ORDER BY apellidos ', self::TABLE_NAME);
        $query .= $limit > 0 ? "LIMIT $limit;" : ';';
        return Postgres::fetchAll($query);
    }

    public function getData(): array
    {
        return [
            'nombres' => strtoupper(trim($this->nombres)),
            'apellidos' => strtoupper(trim($this->apellidos)),
            'celular_personal' => trim($this->celular_personal),
            'celular_empresa' => trim($this->celular_empresa),
            'empresa' => strtoupper(trim($this->empresa))
        ];
    }
}
