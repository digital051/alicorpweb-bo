document.addEventListener("DOMContentLoaded", function () {
    function actualizarCampos(formulario) {
        const lugarDocu = formulario.querySelector("#lugardocu");

        const campos = {
            titulo: formulario.querySelector("input[name='titulo']").closest(".mb-3"),
            subtitulo: formulario.querySelector("input[name='subtitulo']").closest(".mb-3"),
            anio: formulario.querySelector("input[name='anio']").closest(".mb-3"),
            contenido: formulario.querySelector("textarea[name='contenido']").closest(".mb-3"),
            fileInput: formulario.querySelector("#fileInput").closest(".mb-3"),
            linkInput: formulario.querySelector("#linkInput").closest(".mb-3")
        };

        function ocultarTodosLosCampos() {
            Object.values(campos).forEach(campo => {
                campo.style.display = "none";
            });
        }

        function toggleCampos() {
            ocultarTodosLosCampos(); // Primero ocultamos todo

            const seleccion = lugarDocu.value;

            if (!seleccion) return; // No hacer nada si no se ha seleccionado una categoría

            // Mostrar solo los campos según la categoría seleccionada
            if (["kits", "acuerdos", "convocatoria", "directorio", "estados", "conferencia", "ejecutivo", "presentaciones", "documento", "politicas", "procedimientos", "reglamentos", "otros"].includes(seleccion)) {
                campos.titulo.style.display = "block";
            }
            if (["directorio", "ejecutivo", "estados", "conferencia"].includes(seleccion)) {
                campos.subtitulo.style.display = "block";
            }
            if (["acuerdos", "convocatoria", "estados", "conferencia"].includes(seleccion)) {
                campos.anio.style.display = "block";
            }
            if (["directorio", "ejecutivo", "presentaciones"].includes(seleccion)) {
                campos.contenido.style.display = "block";
            }
            if (["kits", "acuerdos", "convocatoria", "estados", "conferencia", "presentaciones", "documento", "politicas", "procedimientos", "reglamentos", "otros","directorio"].includes(seleccion)) {
                campos.fileInput.style.display = "block";
            }
            if (seleccion === "documento") {
                campos.linkInput.style.display = "block";
            }
        }

        // Ocultar todos los campos al cargar la página
        ocultarTodosLosCampos();

        // Agregar evento de cambio al select
        lugarDocu.addEventListener("change", toggleCampos);

        // Si estamos en editar, ejecutar la lógica para mostrar los campos correctos
        if (lugarDocu.value) {
            toggleCampos();
        }
    }

    // Aplicar la lógica al formulario de agregar
    const formAgregar = document.querySelector("#form_agregar");
    if (formAgregar) {
        actualizarCampos(formAgregar);
    }

    // Aplicar la lógica al formulario de editar
    const formEditar = document.querySelector("#form_editar");
    if (formEditar) {
        actualizarCampos(formEditar);
    }
});
