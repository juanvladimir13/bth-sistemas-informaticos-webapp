<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Models;

use PGDatabase\Postgres;

class MServicio
{
    private const TABLE_NAME = 'public.servicio';
    private int $id;
    private string $nombre;
    private string $descripcion;
    private int $precio_aproximado;
    private int $tiempo_entrega;

    public function setData(array $data): void
    {
        $this->id = \array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->nombre = \array_key_exists('nombre', $data) ? $data['nombre'] : '';
        $this->descripcion = \array_key_exists('descripcion', $data) ? $data['descripcion'] : '';
        $this->precio_aproximado = \array_key_exists('precio_aproximado', $data) ? (int)$data['precio_aproximado'] : 0;
        $this->tiempo_entrega = \array_key_exists('tiempo_entrega', $data) ? (int)$data['tiempo_entrega'] : 1;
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
        $query = sprintf('SELECT * FROM %s ORDER BY nombre ', self::TABLE_NAME);
        $query .= $limit > 0 ? "LIMIT $limit;" : ';';
        return Postgres::fetchAll($query);
    }

    public function getData(): array
    {
        return [
            'nombre' => strtoupper(trim($this->nombre)),
            'descripcion' => strtoupper(trim($this->descripcion)),
            'precio_aproximado' => $this->precio_aproximado,
            'tiempo_entrega' => $this->tiempo_entrega
        ];
    }

}
