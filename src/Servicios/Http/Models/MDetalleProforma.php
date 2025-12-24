<?php

/**
 * @author Juan Vladimir <juanvladimir13@gmail.com>
 * @link https://github.com/juanvladimir13
 */

declare(strict_types=1);

namespace SistemasInformaticos\Servicios\Http\Models;

use PGDatabase\Postgres;

class MDetalleProforma
{
    private const TABLE_NAME = 'public.detalle_proforma';
    private int $id;
    private string $proforma_id;
    private string $servicio_id;

    public function setData(array $data): void
    {
        $this->id = \array_key_exists('id', $data) ? (int)$data['id'] : 0;
        $this->proforma_id = \array_key_exists('proforma_id', $data) ? $data['proforma_id'] : '';
        $this->servicio_id = \array_key_exists('servicio_id', $data) ? $data['servicio_id'] : '';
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

    public function fetchAll(string $proforma_id): array
    {
        $query = 'select s.* ';
        $query .= 'from detalle_proforma dp, servicio s ';
        $query .= 'where dp.servicio_id = s.id and dp.proforma_id = $1 order by s.nombre;';
        return Postgres::fetchAllParams($query, [$proforma_id]);
    }

    public function getData(): array
    {
        return [
            'proforma_id' => $this->proforma_id,
            'servicio_id' => $this->servicio_id
        ];
    }

}
