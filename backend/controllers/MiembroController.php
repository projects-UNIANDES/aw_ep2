<?php

class MiembroController extends Controller
{
    private const NO_EXISTE = 'El miembro solicitado no existe.';
    private const FECHA_MINIMA = '1900-01-01';

    private Miembro $miembros;

    public function __construct(mysqli $conexion)
    {
        $this->miembros = new Miembro($conexion);
    }

    public function todos(): void
    {
        self::responder(200, $this->miembros->todos());
    }

    public function uno(): void
    {
        $id = $this->leerId($_GET);
        $miembro = $id === null ? null : $this->miembros->buscar($id);

        if ($miembro === null) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        self::responder(200, $miembro);
    }

    public function guardar(): void
    {
        $datos = $this->leerFormulario();
        $errores = $this->validar($datos);

        if ($errores !== []) {
            $this->responderErrores($errores);
            return;
        }

        $id = $this->miembros->guardar($datos);

        self::responder(201, ['mensaje' => 'Miembro registrado correctamente.', 'id' => $id]);
    }

    public function actualizar(): void
    {
        $id = $this->leerId($_POST);

        if ($id === null || $this->miembros->buscar($id) === null) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        $datos = $this->leerFormulario();
        $errores = $this->validar($datos);

        if ($errores !== []) {
            $this->responderErrores($errores);
            return;
        }

        $this->miembros->actualizar($id, $datos);

        self::responder(200, ['mensaje' => 'Miembro actualizado correctamente.']);
    }

    public function eliminar(): void
    {
        $id = $this->leerId($_POST);

        try {
            $eliminado = $id !== null && $this->miembros->eliminar($id);
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() !== self::ERROR_TIENE_DEPENDENCIAS) {
                throw $error;
            }
            self::responder(409, [
                'error' => 'No se puede eliminar el miembro porque tiene sesiones de entrenamiento registradas.',
            ]);
            return;
        }

        if (!$eliminado) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        self::responder(200, ['mensaje' => 'Miembro eliminado correctamente.']);
    }

    private function leerFormulario(): array
    {
        return [
            'nombre' => $this->leerTexto('nombre'),
            'apellido' => $this->leerTexto('apellido'),
            'fecha_nacimiento' => $this->leerFecha('fecha_nacimiento', self::FECHA_MINIMA, date('Y-m-d')),
            'tipo_membresia' => $this->leerTexto('tipo_membresia'),
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];

        if (!$this->textoValido($datos['nombre'], 80)) {
            $errores[] = 'El nombre es obligatorio y debe tener máximo 80 caracteres.';
        }

        if (!$this->textoValido($datos['apellido'], 80)) {
            $errores[] = 'El apellido es obligatorio y debe tener máximo 80 caracteres.';
        }

        if ($datos['fecha_nacimiento'] === null) {
            $errores[] = 'La fecha de nacimiento debe ser válida y no puede ser posterior a hoy.';
        }

        if (!in_array($datos['tipo_membresia'], Miembro::TIPOS_MEMBRESIA, true)) {
            $errores[] = 'El tipo de membresía debe ser: ' . implode(', ', Miembro::TIPOS_MEMBRESIA) . '.';
        }

        return $errores;
    }
}
