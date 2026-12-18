<?php

class Miembro
{
    public const TIPOS_MEMBRESIA = ['Mensual', 'Trimestral', 'Semestral', 'Anual'];

    private const COLUMNAS = 'miembro_id, nombre, apellido, fecha_nacimiento, tipo_membresia';

    public function __construct(private mysqli $conexion) {}

    public function todos(): array
    {
        $stmt = $this->conexion->prepare(
            'SELECT ' . self::COLUMNAS . ', TIMESTAMPDIFF(YEAR, fecha_nacimiento, CURDATE()) AS edad
             FROM miembros ORDER BY apellido, nombre'
        );
        $stmt->execute();
        $miembros = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $miembros;
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->conexion->prepare('SELECT ' . self::COLUMNAS . ' FROM miembros WHERE miembro_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $miembro = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $miembro ?: null;
    }

    public function guardar(array $datos): int
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO miembros (nombre, apellido, fecha_nacimiento, tipo_membresia) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'ssss',
            $datos['nombre'],
            $datos['apellido'],
            $datos['fecha_nacimiento'],
            $datos['tipo_membresia']
        );
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return $id;
    }

    public function actualizar(int $id, array $datos): void
    {
        $stmt = $this->conexion->prepare(
            'UPDATE miembros
             SET nombre = ?, apellido = ?, fecha_nacimiento = ?, tipo_membresia = ?
             WHERE miembro_id = ?'
        );
        $stmt->bind_param(
            'ssssi',
            $datos['nombre'],
            $datos['apellido'],
            $datos['fecha_nacimiento'],
            $datos['tipo_membresia'],
            $id
        );
        $stmt->execute();
        $stmt->close();
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->conexion->prepare('DELETE FROM miembros WHERE miembro_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $eliminado = $stmt->affected_rows > 0;
        $stmt->close();

        return $eliminado;
    }
}
