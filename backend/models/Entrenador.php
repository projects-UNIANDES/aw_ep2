<?php

class Entrenador
{
    private const COLUMNAS = 'entrenador_id, nombre, especialidad, telefono, email';

    public function __construct(private mysqli $conexion) {}

    public function todos(): array
    {
        $stmt = $this->conexion->prepare('SELECT ' . self::COLUMNAS . ' FROM entrenadores ORDER BY nombre');
        $stmt->execute();
        $entrenadores = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $entrenadores;
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->conexion->prepare('SELECT ' . self::COLUMNAS . ' FROM entrenadores WHERE entrenador_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $entrenador = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $entrenador ?: null;
    }

    public function guardar(array $datos): int
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO entrenadores (nombre, especialidad, telefono, email) VALUES (?, ?, ?, ?)'
        );
        $stmt->bind_param('ssss', $datos['nombre'], $datos['especialidad'], $datos['telefono'], $datos['email']);
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return $id;
    }

    public function actualizar(int $id, array $datos): void
    {
        $stmt = $this->conexion->prepare(
            'UPDATE entrenadores SET nombre = ?, especialidad = ?, telefono = ?, email = ? WHERE entrenador_id = ?'
        );
        $stmt->bind_param(
            'ssssi',
            $datos['nombre'],
            $datos['especialidad'],
            $datos['telefono'],
            $datos['email'],
            $id
        );
        $stmt->execute();
        $stmt->close();
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->conexion->prepare('DELETE FROM entrenadores WHERE entrenador_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $eliminado = $stmt->affected_rows > 0;
        $stmt->close();

        return $eliminado;
    }
}
