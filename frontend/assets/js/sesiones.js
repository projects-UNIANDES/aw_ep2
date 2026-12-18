$(function () {
  const $form = $("#formSesion");
  const $tabla = $("#tablaSesiones");
  const $miembro = $("#sesionMiembro");
  const $entrenador = $("#sesionEntrenador");
  const $mensaje = $("#mensajeSesiones");
  const mostrarError = App.mensajeError($mensaje);
  const ids = {
    titulo: "#tituloFormSesion",
    guardar: "#btnGuardarSesion",
    cancelar: "#btnCancelarSesion",
  };

  function cargar() {
    App.api("sesiones", "todos")
      .done(function (sesiones) {
        $tabla.empty();
        $("#totalSesiones").text(sesiones.length);

        if (sesiones.length === 0) {
          $tabla.append(
            App.filaVacia(8, "No hay sesiones de entrenamiento registradas."),
          );
          return;
        }

        $.each(sesiones, function (_, sesion) {
          $tabla.append(
            $("<tr>").append(
              App.celda(sesion.sesion_id, "text-body-secondary"),
              App.celda(sesion.miembro, "fw-bold"),
              $("<td>").append(App.textoMembresia(sesion.tipo_membresia)),
              $("<td>").append(
                $("<div>").text(sesion.entrenador),
                $('<small class="text-body-secondary">').text(
                  sesion.especialidad,
                ),
              ),
              App.celda(App.fecha(sesion.fecha)),
              App.celda(App.hora(sesion.hora)),
              App.celda(sesion.duracion_minutos + " min", "text-center"),
              $('<td class="text-end">').append(
                App.botonesAcciones(sesion.sesion_id),
              ),
            ),
          );
        });
      })
      .fail(mostrarError);
  }

  function llenarSelect($select, textoInicial, items, crearOpcion) {
    const seleccionado = $select.val();

    $select.empty().append($('<option value="">').text(textoInicial));
    $.each(items, function (_, item) {
      $select.append(crearOpcion(item));
    });

    $select.val(seleccionado);
    if ($select.val() === null) {
      $select.val("");
    }
  }

  function cargarOpciones() {
    return $.when(
      App.api("miembros", "todos"),
      App.api("entrenadores", "todos"),
    )
      .done(function (respuestaMiembros, respuestaEntrenadores) {
        llenarSelect(
          $miembro,
          "Selecciona un miembro",
          respuestaMiembros[0],
          function (miembro) {
            return $("<option>")
              .val(miembro.miembro_id)
              .text(
                miembro.apellido +
                  " " +
                  miembro.nombre +
                  " (" +
                  miembro.tipo_membresia +
                  ")",
              );
          },
        );

        llenarSelect(
          $entrenador,
          "Selecciona un entrenador",
          respuestaEntrenadores[0],
          function (entrenador) {
            return $("<option>")
              .val(entrenador.entrenador_id)
              .text(entrenador.nombre + " - " + entrenador.especialidad);
          },
        );
      })
      .fail(mostrarError);
  }

  function reiniciar() {
    App.limpiarFormulario($form);
    App.modoEdicion(ids, false, "sesión");
  }

  $form.on("submit", function (evento) {
    evento.preventDefault();
    if (!App.formularioValido($form)) {
      return;
    }

    const accion = $("#sesionId").val() ? "actualizar" : "guardar";

    App.api("sesiones", accion, $form.serialize())
      .done(function (respuesta) {
        App.mensaje($mensaje, "exito", respuesta.mensaje);
        reiniciar();
        cargar();
      })
      .fail(mostrarError);
  });

  $("#btnCancelarSesion").on("click", reiniciar);

  $tabla.on("click", ".btn-editar", function () {
    const id = $(this).data("id");

    $.when(cargarOpciones(), App.api("sesiones", "uno", { id: id }))
      .done(function (_, respuestaSesion) {
        const sesion = respuestaSesion[0];

        $form.removeClass("was-validated");
        $("#sesionId").val(sesion.sesion_id);
        $miembro.val(sesion.miembro_id);
        $entrenador.val(sesion.entrenador_id);
        $("#sesionFecha").val(sesion.fecha);
        $("#sesionHora").val(App.hora(sesion.hora));
        $("#sesionDuracion").val(sesion.duracion_minutos);
        App.modoEdicion(ids, true, "sesión");
        App.enfocarFormulario($form, $miembro);
      })
      .fail(mostrarError);
  });

  $tabla.on("click", ".btn-eliminar", function () {
    const id = $(this).data("id");

    App.confirmar(
      "¿Eliminar la sesión de entrenamiento #" + id + "?",
      function () {
        App.api("sesiones", "eliminar", { id: id })
          .done(function (respuesta) {
            App.mensaje($mensaje, "exito", respuesta.mensaje);
            if (String($("#sesionId").val()) === String(id)) {
              reiniciar();
            }
            cargar();
          })
          .fail(mostrarError);
      },
    );
  });

  App.alCambiarDatos(function () {
    cargarOpciones();
    cargar();
  });

  $("#tab-sesiones").on("shown.bs.tab", cargarOpciones);

  cargarOpciones();
  cargar();
});
