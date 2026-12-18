$(function () {
  const $form = $("#formEntrenador");
  const $tabla = $("#tablaEntrenadores");
  const $mensaje = $("#mensajeEntrenadores");
  const mostrarError = App.mensajeError($mensaje);
  const ids = {
    titulo: "#tituloFormEntrenador",
    guardar: "#btnGuardarEntrenador",
    cancelar: "#btnCancelarEntrenador",
  };

  function cargar() {
    App.api("entrenadores", "todos")
      .done(function (entrenadores) {
        $tabla.empty();
        $("#totalEntrenadores").text(entrenadores.length);

        if (entrenadores.length === 0) {
          $tabla.append(App.filaVacia(6, "No hay entrenadores registrados."));
          return;
        }

        $.each(entrenadores, function (_, entrenador) {
          $tabla.append(
            $("<tr>").append(
              App.celda(entrenador.entrenador_id, "text-body-secondary"),
              App.celda(entrenador.nombre, "fw-bold"),
              App.celda(entrenador.especialidad),
              App.celda(entrenador.telefono),
              App.celda(entrenador.email),
              $('<td class="text-end">').append(App.botonesAcciones(entrenador.entrenador_id)),
            ),
          );
        });
      })
      .fail(mostrarError);
  }

  function reiniciar() {
    App.limpiarFormulario($form);
    App.modoEdicion(ids, false, "entrenador");
  }

  $form.on("submit", function (evento) {
    evento.preventDefault();
    if (!App.formularioValido($form)) {
      return;
    }

    const accion = $("#entrenadorId").val() ? "actualizar" : "guardar";

    App.api("entrenadores", accion, $form.serialize())
      .done(function (respuesta) {
        App.mensaje($mensaje, "exito", respuesta.mensaje);
        reiniciar();
        cargar();
        App.notificarCambio();
      })
      .fail(mostrarError);
  });

  $("#btnCancelarEntrenador").on("click", reiniciar);

  $tabla.on("click", ".btn-editar", function () {
    App.api("entrenadores", "uno", { id: $(this).data("id") })
      .done(function (entrenador) {
        $form.removeClass("was-validated");
        $("#entrenadorId").val(entrenador.entrenador_id);
        $("#entrenadorNombre").val(entrenador.nombre);
        $("#entrenadorEspecialidad").val(entrenador.especialidad);
        $("#entrenadorTelefono").val(entrenador.telefono);
        $("#entrenadorEmail").val(entrenador.email);
        App.modoEdicion(ids, true, "entrenador");
        App.enfocarFormulario($form, $("#entrenadorNombre"));
      })
      .fail(mostrarError);
  });

  $tabla.on("click", ".btn-eliminar", function () {
    const id = $(this).data("id");
    const nombre = $(this).closest("tr").children().eq(1).text();

    App.confirmar('¿Eliminar al entrenador "' + nombre + '"?', function () {
      App.api("entrenadores", "eliminar", { id: id })
        .done(function (respuesta) {
          App.mensaje($mensaje, "exito", respuesta.mensaje);
          if (String($("#entrenadorId").val()) === String(id)) {
            reiniciar();
          }
          cargar();
          App.notificarCambio();
        })
        .fail(mostrarError);
    });
  });

  cargar();
});
