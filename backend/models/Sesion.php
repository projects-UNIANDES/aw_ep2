<?php

class Sesion
{
    public function __construct(private mysqli $conexion) {}

    public function todos(): array
    {
        $stmt = $this->conexion->prepare(
            "SELECT s.sesion_id, s.miembro_id, s.entrenador_id, s.fecha, s.hora, s.duracion_minutos,
                    CONCAT(m.nombre, ' ', m.apellido) AS miembro, m.tipo_membresia,
                    e.nombre AS entrenador, e.especialidad
             FROM sesiones_entrenamiento s
             INNER JOIN miembros m ON m.miembro_id = s.miembro_id
             INNER JOIN entrenadores e ON e.entrenador_id = s.entrenador_id
             ORDER BY s.fecha, s.hora, s.sesion_id"
        );
        $stmt->execute();
        $sesiones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return $sesiones;
    }

    public function buscar(int $id): ?array
    {
        $stmt = $this->conexion->prepare(
            'SELECT sesion_id, miembro_id, entrenador_id, fecha, hora, duracion_minutos
             FROM sesiones_entrenamiento WHERE sesion_id = ?'
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $sesion = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        return $sesion ?: null;
    }

    public function guardar(array $datos): int
    {
        $stmt = $this->conexion->prepare(
            'INSERT INTO sesiones_entrenamiento (miembro_id, entrenador_id, fecha, hora, duracion_minutos)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->bind_param(
            'iissi',
            $datos['miembro_id'],
            $datos['entrenador_id'],
            $datos['fecha'],
            $datos['hora'],
            $datos['duracion_minutos']
        );
        $stmt->execute();
        $id = $stmt->insert_id;
        $stmt->close();

        return $id;
    }

    public function actualizar(int $id, array $datos): void
    {
        $stmt = $this->conexion->prepare(
            'UPDATE sesiones_entrenamiento
             SET miembro_id = ?, entrenador_id = ?, fecha = ?, hora = ?, duracion_minutos = ?
             WHERE sesion_id = ?'
        );
        $stmt->bind_param(
            'iissii',
            $datos['miembro_id'],
            $datos['entrenador_id'],
            $datos['fecha'],
            $datos['hora'],
            $datos['duracion_minutos'],
            $id
        );
        $stmt->execute();
        $stmt->close();
    }

    public function eliminar(int $id): bool
    {
        $stmt = $this->conexion->prepare('DELETE FROM sesiones_entrenamiento WHERE sesion_id = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $eliminado = $stmt->affected_rows > 0;
        $stmt->close();

        return $eliminado;
    }
}
