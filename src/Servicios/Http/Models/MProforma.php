<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Models;

use PGDatabase\Postgres;

class MProforma
{
    private const TABLE_NAME = 'public.proforma';
    private int $id;
    private string $fecha;
    private string $fecha_valida;
    private int $cliente_id;

    public function setData(array $data): void
    {
        $this->id = \array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->fecha = \array_key_exists('fecha', $data) ? $data['fecha'] : '';
        $this->fecha_valida = \array_key_exists('fecha_valida', $data) ? $data['fecha_valida'] : '';
        $this->cliente_id = \array_key_exists('cliente_id', $data) ? (int)$data['cliente_id'] : 0;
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
        $query = sprintf('SELECT * FROM %s ORDER BY 1 ', self::TABLE_NAME);
        $query .= $limit > 0 ? "LIMIT $limit;" : ';';
        return Postgres::fetchAll($query);
    }

    public function getData(): array
    {
        return [
            'cliente_id' => $this->cliente_id
        ];
    }
}
