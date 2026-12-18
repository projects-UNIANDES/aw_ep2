<?php

class EntrenadorController extends Controller
{
    private const NO_EXISTE = 'El entrenador solicitado no existe.';
    private const EMAIL_DUPLICADO = 'Ya existe un entrenador registrado con ese email.';

    private Entrenador $entrenadores;

    public function __construct(mysqli $conexion)
    {
        $this->entrenadores = new Entrenador($conexion);
    }

    public function todos(): void
    {
        self::responder(200, $this->entrenadores->todos());
    }

    public function uno(): void
    {
        $id = $this->leerId($_GET);
        $entrenador = $id === null ? null : $this->entrenadores->buscar($id);

        if ($entrenador === null) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        self::responder(200, $entrenador);
    }

    public function guardar(): void
    {
        $datos = $this->leerFormulario();
        $errores = $this->validar($datos);

        if ($errores !== []) {
            $this->responderErrores($errores);
            return;
        }

        try {
            $id = $this->entrenadores->guardar($datos);
        } catch (mysqli_sql_exception $error) {
            $this->manejarEmailDuplicado($error);
            return;
        }

        self::responder(201, ['mensaje' => 'Entrenador registrado correctamente.', 'id' => $id]);
    }

    public function actualizar(): void
    {
        $id = $this->leerId($_POST);

        if ($id === null || $this->entrenadores->buscar($id) === null) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        $datos = $this->leerFormulario();
        $errores = $this->validar($datos);

        if ($errores !== []) {
            $this->responderErrores($errores);
            return;
        }

        try {
            $this->entrenadores->actualizar($id, $datos);
        } catch (mysqli_sql_exception $error) {
            $this->manejarEmailDuplicado($error);
            return;
        }

        self::responder(200, ['mensaje' => 'Entrenador actualizado correctamente.']);
    }

    public function eliminar(): void
    {
        $id = $this->leerId($_POST);

        try {
            $eliminado = $id !== null && $this->entrenadores->eliminar($id);
        } catch (mysqli_sql_exception $error) {
            if ($error->getCode() !== self::ERROR_TIENE_DEPENDENCIAS) {
                throw $error;
            }
            self::responder(409, [
                'error' => 'No se puede eliminar el entrenador porque tiene sesiones de entrenamiento registradas.',
            ]);
            return;
        }

        if (!$eliminado) {
            self::responder(404, ['error' => self::NO_EXISTE]);
            return;
        }

        self::responder(200, ['mensaje' => 'Entrenador eliminado correctamente.']);
    }

    private function manejarEmailDuplicado(mysqli_sql_exception $error): void
    {
        if ($error->getCode() !== self::ERROR_DUPLICADO) {
            throw $error;
        }

        self::responder(409, ['error' => self::EMAIL_DUPLICADO]);
    }

    private function leerFormulario(): array
    {
        return [
            'nombre' => $this->leerTexto('nombre'),
            'especialidad' => $this->leerTexto('especialidad'),
            'telefono' => $this->leerTexto('telefono'),
            'email' => $this->leerTexto('email'),
        ];
    }

    private function validar(array $datos): array
    {
        $errores = [];

        if (!$this->textoValido($datos['nombre'], 120)) {
            $errores[] = 'El nombre es obligatorio y debe tener máximo 120 caracteres.';
        }

        if (!$this->textoValido($datos['especialidad'], 100)) {
            $errores[] = 'La especialidad es obligatoria y debe tener máximo 100 caracteres.';
        }

        if (preg_match('/^\+?\d{7,15}$/', $datos['telefono']) !== 1) {
            $errores[] = 'El teléfono debe tener entre 7 y 15 dígitos (puede iniciar con +).';
        }

        if (strlen($datos['email']) > 150 || filter_var($datos['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errores[] = 'El email no es válido.';
        }

        return $errores;
    }
}
