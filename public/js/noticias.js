var USERNAME_CHECK_DELAY = 800;

var userInputValCount = 0;
var userInputVal = '';

window.handlePossibleUserInputChange = function() {
    let $userInput = $('#slug');
    let $checkDiv = $('#userCheckLine');

    if ($userInput.val() === userInputVal) return;
    userInputVal = $userInput.val();

    let userInputValCountCapture = ++userInputValCount; // Captura de cierre

    setTimeout(function() {
        if (userInputValCountCapture !== userInputValCount) return;
        checkUsername();
    }, USERNAME_CHECK_DELAY);

    if ($userInput.val().trim() === '') {
        $checkDiv.text('');
    } else {
        $checkDiv.attr({'class':'checking'}).text('Verificando...');
    }
};

$('#slug')
    .on('keyup change', handlePossibleUserInputChange)
    .on('drop mouseup paste', function() {
        setTimeout(handlePossibleUserInputChange);
    });

window.checkUsername = function() {
    let $checkDiv = $('#userCheckLine');
    let $userInput = $('#slug');
    let $submitButton = $('input[name="enviar"]'); // Obtener el botón de enviar
    let slugValue = $userInput.val().trim();

    if (slugValue === '') {
        $checkDiv.text('').removeClass('taken notTaken');
        $submitButton.show(); // Si el campo está vacío, mostramos el botón
        return;
    }

    $.ajax({
        url: '/al-control/ajax-noticia-slug',
        type: 'POST',
        data: { slug: slugValue },
        dataType: 'json',
        success: function(response) {
            if (response.taken) {
                $checkDiv.removeClass('notTaken').addClass('taken').text('Este slug está ocupado.');
                $submitButton.hide(); // Ocultar el botón si el slug está ocupado
            } else {
                $checkDiv.removeClass('taken').addClass('notTaken').text('Este slug está disponible.');
                $submitButton.show(); // Mostrar el botón si el slug está disponible
            }
        },
        error: function() {
            $checkDiv.removeClass('taken notTaken').addClass('error').text('Error al verificar el slug.');
            $submitButton.hide(); // Ocultar el botón si hay un error en la verificación
        }
    });
};

$(document).ready(function(){
    $('#busqueda').on('input', function(){
        const texto = $(this).val();

        if (texto.length > 1) {
            $.ajax({
                url: '/al-control/ajax-noticia-traductor',
                method: 'POST',
                data: { busqueda: texto },
                success: function(response) {
                    $('#sugerencias').empty();
                    if (response.resultados && response.resultados.length > 0) {
                        response.resultados.forEach(function(item) {
                            $('#sugerencias').append(
                                '<a href="#" class="list-group-item list-group-item-action suggest-item" data-slug="' + item.slug + '" data-titulo="' + item.titulo + '">' +
                                item.titulo +
                                '</a>'
                            );
                        });
                    } else {
                        $('#sugerencias').append('<div class="list-group-item">No hay coincidencias</div>');
                    }
                }
            });
        } else {
            $('#sugerencias').empty();
        }
    });

    // Al hacer clic en una sugerencia
    $(document).on('click', '.suggest-item', function(e){
        e.preventDefault();
        const slug = $(this).data('slug');
        const titulo = $(this).data('titulo');

        $('#busqueda').val(titulo); // Mostrar el título al usuario
        $('#slugSeleccionado').val(slug); // Guardar el slug real
        $('#sugerencias').empty();
    });

});


