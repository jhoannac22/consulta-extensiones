<?php

namespace Tests\Unit;

use App\Enums\OrganizationalUnitType;
use App\Services\Rrhh\RrhhException;
use App\Services\Rrhh\RrhhMapper;
use PHPUnit\Framework\TestCase;

class RrhhMapperTest extends TestCase
{
    public function test_maps_organigram_unit_and_employee(): void
    {
        $mapper = new RrhhMapper;

        $unit = $mapper->unit([
            'id' => 'd1',
            'parent_id' => null,
            'nombre' => 'Dirección General',
            'tipo' => 'Dirección',
            'orden' => 2,
        ]);

        $employee = $mapper->employee([
            'id' => 'e1',
            'nombre_completo' => 'Ana López',
            'puesto' => 'Analista',
            'extension' => '210',
            'unidad_id' => 'u1',
            'activo' => 'false',
        ]);

        $this->assertSame('d1', $unit['external_id']);
        $this->assertNull($unit['parent_external_id']);
        $this->assertSame(OrganizationalUnitType::Direccion, $unit['type']);
        $this->assertSame(2, $unit['sort_order']);
        $this->assertSame('Ana López', $employee['full_name']);
        $this->assertSame('210', $employee['extension']);
        $this->assertFalse($employee['active']);
    }

    public function test_rejects_a_record_without_identifier(): void
    {
        $this->expectException(RrhhException::class);

        (new RrhhMapper)->employee(['nombre_completo' => 'Sin identificador']);
    }

    public function test_accepts_a_plain_list_or_a_data_wrapper(): void
    {
        $mapper = new RrhhMapper;

        $this->assertTrue($mapper->isListPayload([]));
        $this->assertTrue($mapper->isListPayload(['data' => [['id' => '1']]]));
        $this->assertFalse($mapper->isListPayload(['mensaje' => 'ok']));
    }
}
