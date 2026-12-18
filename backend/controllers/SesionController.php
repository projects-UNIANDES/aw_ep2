<?php

class SesionController extends Controller
{
    private const NO_EXISTE = 'La sesión de entrenamiento solicitada no existe.';
    private const FECHA_MINIMA = '2000-01-01';
    private const FECHA_MAXIMA = '2099-12-31';
    private const DURACION_MINIMA = 15;
    private const DURACION_MAXIMA = 240;

    private Sesion $sesiones;
    private Miembro $miembros;
    private Entrenador $entrenadores;

    public function __construct(mysqli $conexion)
    {
        $this->sesiones = new Sesion($conexion);
        $this->miembros = new Miembro($conexion);
        $this->entrenadores = new Entrenador($conexion);
    }

    public function todos(): void
    {
        self::responder(200, $this->sesiones->todos());
    }

    public function uno(): void
    {
        $id = $this->leerId($_GET);
        $sesion = $id === null ? null : $this->sesiones->buscar($id);

        if ($sesion === null) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        self::responder(200, $sesion);
    }

    public function guardar(): void
    {
        $datos = $this->leerFormulario();
        $errores = $this->validar($datos);

        if ($errores !== []) {
            $this->responderErrores($errores);
            return;
        }

        $id = $this->sesiones->guardar($datos);

        self::responder(201, ['mensaje' => 'Sesión de entrenamiento registrada correctamente.', 'id' => $id]);
    }

    public function actualizar(): void
    {
        $id = $this->leerId($_POST);

        if ($id === null || $this->sesiones->buscar($id) === null) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        $datos = $this->leerFormulario();
        $errores = $this->validar($datos);

        if ($errores !== []) {
            $this->responderErrores($errores);
            return;
        }

        $this->sesiones->actualizar($id, $datos);

        self::responder(200, ['mensaje' => 'Sesión de entrenamiento actualizada correctamente.']);
    }

    public function eliminar(): void
    {
        $id = $this->leerId($_POST);

        if ($id === null || !$this->sesiones->eliminar($id)) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        self::responder(200, ['mensaje' => 'Sesión de entrenamiento eliminada correctamente.']);
    }

    private function leerFormulario(): array
    {
        return [
            'miembro_id' => $this->leerId($_POST, 'miembro_id'),
            'entrenador_id' => $this->leerId($_POST, 'entrenador_id'),
            'fecha' => $this->leerFecha('fecha', self::FECHA_MINIMA, self::FECHA_MAXIMA),
            'hora' => $this->leerHora('hora'),
            'duracion_minutos' => $this->leerEntero('duracion_minutos', self::DURACION_MINIMA, self::DURACION_MAXIMA),
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];

        if ($datos['miembro_id'] === null || $this->miembros->buscar($datos['miembro_id']) === null) {
            $errores[] = 'Selecciona un miembro válido.';
        }

        if ($datos['entrenador_id'] === null || $this->entrenadores->buscar($datos['entrenador_id']) === null) {
            $errores[] = 'Selecciona un entrenador válido.';
        }

        if ($datos['fecha'] === null) {
            $errores[] = 'La fecha debe ser válida (entre el año 2000 y 2099).';
        }

        if ($datos['hora'] === null) {
            $errores[] = 'La hora debe tener el formato HH:MM.';
        }

        if ($datos['duracion_minutos'] === null) {
            $errores[] = 'La duración debe ser un número entero entre '
                . self::DURACION_MINIMA . ' y ' . self::DURACION_MAXIMA . ' minutos.';
        }

        return $errores;
    }
}
