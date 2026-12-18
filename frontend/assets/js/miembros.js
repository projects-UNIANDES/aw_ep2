$(function () {
  const $form = $("#formMiembro");
  const $tabla = $("#tablaMiembros");
  const $mensaje = $("#mensajeMiembros");
  const mostrarError = App.mensajeError($mensaje);
  const ids = {
    titulo: "#tituloFormMiembro",
    guardar: "#btnGuardarMiembro",
    cancelar: "#btnCancelarMiembro",
  };

  function cargar() {
    App.api("miembros", "todos")
      .done(function (miembros) {
        $tabla.empty();
        $("#totalMiembros").text(miembros.length);

        if (miembros.length === 0) {
          $tabla.append(App.filaVacia(6, "No hay miembros registrados."));
          return;
        }

        $.each(miembros, function (_, miembro) {
          $tabla.append(
            $("<tr>").append(
              App.celda(miembro.miembro_id, "text-body-secondary"),
              App.celda(miembro.nombre, "fw-bold"),
              App.celda(miembro.apellido),
              $("<td>").append(
                $("<div>").text(App.fecha(miembro.fecha_nacimiento)),
                $('<small class="text-body-secondary">').text(miembro.edad + " años"),
              ),
              $("<td>").append(App.textoMembresia(miembro.tipo_membresia)),
              $('<td class="text-end">').append(App.botonesAcciones(miembro.miembro_id)),
            ),
          );
        });
      })
      .fail(mostrarError);
  }

  function reiniciar() {
    App.limpiarFormulario($form);
    App.modoEdicion(ids, false, "miembro");
  }

  $form.on("submit", function (evento) {
    evento.preventDefault();
    if (!App.formularioValido($form)) {
      return;
    }

    const accion = $("#miembroId").val() ? "actualizar" : "guardar";

    App.api("miembros", accion, $form.serialize())
      .done(function (respuesta) {
        App.mensaje($mensaje, "exito", respuesta.mensaje);
        reiniciar();
        cargar();
        App.notificarCambio();
      })
      .fail(mostrarError);
  });

  $("#btnCancelarMiembro").on("click", reiniciar);

  $tabla.on("click", ".btn-editar", function () {
    App.api("miembros", "uno", { id: $(this).data("id") })
      .done(function (miembro) {
        $form.removeClass("was-validated");
        $("#miembroId").val(miembro.miembro_id);
        $("#miembroNombre").val(miembro.nombre);
        $("#miembroApellido").val(miembro.apellido);
        $("#miembroFechaNacimiento").val(miembro.fecha_nacimiento);
        $("#miembroMembresia").val(miembro.tipo_membresia);
        App.modoEdicion(ids, true, "miembro");
        App.enfocarFormulario($form, $("#miembroNombre"));
      })
      .fail(mostrarError);
  });

  $tabla.on("click", ".btn-eliminar", function () {
    const id = $(this).data("id");
    const celdas = $(this).closest("tr").children();
    const nombre = celdas.eq(1).text() + " " + celdas.eq(2).text();

    App.confirmar('¿Eliminar al miembro "' + nombre + '"?', function () {
      App.api("miembros", "eliminar", { id: id })
        .done(function (respuesta) {
          App.mensaje($mensaje, "exito", respuesta.mensaje);
          if (String($("#miembroId").val()) === String(id)) {
            reiniciar();
          }
          cargar();
          App.notificarCambio();
        })
        .fail(mostrarError);
    });
  });

  $("#miembroFechaNacimiento").attr("max", App.hoy());
  cargar();
});
